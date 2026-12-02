
"""HubSpot CRM integration for Bloom callback requests."""

import logging
import os
from dataclasses import dataclass
from uuid import uuid4

import httpx

from callback import CallbackRequest


logger = logging.getLogger(__name__)

BASE_URL = "https://api.hubapi.com"

CONTACTS_PATH = "/crm/v3/objects/contacts"


class CRMError(RuntimeError):
    """Raised when a callback cannot be saved safely."""


@dataclass(frozen=True)
class CRMResult:
    contact_id: str
    operation: str
    mocked: bool = False


# Temporary in-memory storage for local development.
_mock_contacts: dict[str, str] = {}


def mock_contact(request: CallbackRequest) -> CRMResult:
    """Simulate contact creation and updates without API calls."""

    existing_id = _mock_contacts.get(request.phone)

    if existing_id:
        return CRMResult(
            contact_id=existing_id,
            operation="updated",
            mocked=True,
        )

    contact_id = f"mock-{uuid4().hex[:12]}"

    _mock_contacts[request.phone] = contact_id

    return CRMResult(
        contact_id=contact_id,
        operation="created",
        mocked=True,
    )


def contact_properties(
    request: CallbackRequest,
) -> dict[str, str]:
    """Map validated callback details to HubSpot properties."""

    first_name, _, last_name = request.name.partition(" ")

    callback_property = os.getenv(
        "HUBSPOT_CALLBACK_PROPERTY",
        "bloom_callback_time",
    ).strip()

    if not callback_property:
        raise CRMError("Callback property is not configured.")

    return {
        "firstname": first_name,
        "lastname": last_name,
        "phone": request.phone,
        callback_property: request.best_time,
    }


def find_contact(
    client: httpx.Client,
    phone: str,
) -> str | None:
    """Find an existing contact using common AU phone formats."""

    national = "0" + phone[3:]

    candidates = {
        phone,
        phone[1:],
        national,
        f"{national[:4]} {national[4:7]} {national[7:]}",
        f"+61 {national[1:4]} {national[4:7]} {national[7:]}",
    }

    response = client.post(
        f"{CONTACTS_PATH}/search",
        json={
            "filterGroups": [
                {
                    "filters": [
                        {
                            "propertyName": "phone",
                            "operator": "IN",
                            "values": sorted(candidates),
                        }
                    ]
                }
            ],
            "properties": ["phone"],
            "limit": 2,
        },
    )

    response.raise_for_status()

    data = response.json()
    results = data["results"]

    if data.get("total", len(results)) > 1:
        raise CRMError(
            "Multiple contacts match this phone number."
        )

    if not results:
        return None

    return str(results[0]["id"])


def save_callback(
    request: CallbackRequest,
) -> CRMResult:
    """Create or update a HubSpot contact."""

    mode = os.getenv(
        "HUBSPOT_MODE",
        "mock",
    ).strip().lower()

    if mode == "mock":
        return mock_contact(request)

    if mode != "live":
        raise CRMError("Unsupported CRM mode.")

    token = os.getenv(
        "HUBSPOT_ACCESS_TOKEN",
        "",
    ).strip()

    if not token:
        raise CRMError("HubSpot credentials are not configured.")

    properties = contact_properties(request)

    try:
        with httpx.Client(
            base_url=BASE_URL,
            timeout=10.0,
            follow_redirects=False,
            headers={
                "Authorization": f"Bearer {token}",
                "Content-Type": "application/json",
                "Accept": "application/json",
            },
        ) as client:
            contact_id = find_contact(
                client,
                request.phone,
            )

            if contact_id:
                response = client.patch(
                    f"{CONTACTS_PATH}/{contact_id}",
                    json={"properties": properties},
                )

                operation = "updated"

            else:
                response = client.post(
                    CONTACTS_PATH,
                    json={"properties": properties},
                )

                operation = "created"

            response.raise_for_status()

            result_id = str(response.json()["id"])

            logger.info(
                "HubSpot callback saved: operation=%s",
                operation,
            )

            return CRMResult(
                contact_id=result_id,
                operation=operation,
            )

    except httpx.HTTPStatusError as exc:
        logger.warning(
            "HubSpot request failed: method=%s path=%s status=%s",
            exc.request.method,
            exc.request.url.path,
            exc.response.status_code,
        )

    try:
        error = exc.response.json()

        logger.warning(
            "HubSpot error: category=%s correlation_id=%s",
            error.get("category"),
            error.get("correlationId"),
        )

        for item in error.get("errors", []):
            logger.warning(
                "HubSpot validation error: code=%s",
                item.get("code"),
            )

    except (ValueError, AttributeError, TypeError):
        logger.warning(
            "HubSpot returned an unreadable error response."
        )

    raise CRMError(
        "HubSpot rejected the callback request."
    ) from exc
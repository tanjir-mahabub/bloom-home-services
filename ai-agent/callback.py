
"""Callback request validation and contact extraction."""

import re

from pydantic import BaseModel, Field, field_validator


def normalize_phone(value: str) -> str:
    """Normalize Australian mobile and landline numbers."""

    value = value.strip()

    if not re.fullmatch(r"\+?[\d\s().-]+", value):
        raise ValueError("Enter a valid Australian phone number.")

    phone = re.sub(r"[\s().-]", "", value)

    if phone.startswith("+61"):
        phone = phone[3:]

    elif phone.startswith("0061"):
        phone = phone[4:]

    elif phone.startswith("61") and len(phone) == 11:
        phone = phone[2:]

    elif phone.startswith("0"):
        phone = phone[1:]

    else:
        raise ValueError("Include the Australian area or country code.")

    if not re.fullmatch(r"[23478]\d{8}", phone):
        raise ValueError("Enter a valid Australian phone number.")

    return f"+61{phone}"


class CallbackRequest(BaseModel):
    """Validated callback details."""

    name: str = Field(min_length=2, max_length=100)
    phone: str = Field(min_length=8, max_length=32)
    best_time: str = Field(min_length=2, max_length=100)

    @field_validator("name")
    @classmethod
    def validate_name(cls, value: str) -> str:
        value = " ".join(value.split())

        if not re.fullmatch(
            r"[^\W\d_]+(?:[ .'-][^\W\d_]+)*",
            value,
            flags=re.UNICODE,
        ):
            raise ValueError("Enter a valid name.")

        return value

    @field_validator("phone")
    @classmethod
    def validate_phone(cls, value: str) -> str:
        return normalize_phone(value)

    @field_validator("best_time")
    @classmethod
    def validate_best_time(cls, value: str) -> str:
        value = " ".join(value.split())

        if len(value) < 2:
            raise ValueError("Enter your preferred callback time.")

        return value


def extract_callback(message: str) -> CallbackRequest | None:
    """Extract common inline callback details without an LLM."""

    phone_match = re.search(
        r"(?<!\d)(?:\+61|0061|61|0)"
        r"[\s.-]?[23478](?:[\s.-]?\d){8}(?!\d)",
        message,
    )

    name_match = re.search(
        r"(?:my name is|name:|i['’]m|i am)\s+"
        r"([^\d,;\n]+?)(?=\s*(?:[,;\n]|\+?\d|$))",
        message,
        re.IGNORECASE,
    )

    time_match = re.search(
        r"\b(mornings?|afternoons?|evenings?|"
        r"anytime|weekdays?)\b",
        message,
        re.IGNORECASE,
    )

    if not all((phone_match, name_match, time_match)):
        return None

    try:
        return CallbackRequest(
            name=name_match.group(1).strip(),
            phone=phone_match.group(0),
            best_time=time_match.group(0).capitalize(),
        )

    except ValueError:
        return None

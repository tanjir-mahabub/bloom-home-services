
"""HTTP interface for the Bloom Home Services AI assistant."""

import logging
from pathlib import Path

from fastapi import FastAPI, Request
from fastapi.exceptions import RequestValidationError
from fastapi.responses import FileResponse, JSONResponse
from fastapi.staticfiles import StaticFiles
from pydantic import BaseModel, Field

from assistant import (
    ANSWERS,
    ChatResponse,
    chat,
    safety_topic,
    submit_callback,
)
from callback import CallbackRequest


logging.basicConfig(
    level=logging.INFO,
    format="%(levelname)s: %(message)s",
)

logging.getLogger("httpx").setLevel(logging.WARNING)
logging.getLogger("openai").setLevel(logging.WARNING)
logging.getLogger("google_genai").setLevel(logging.WARNING)


BASE_DIR = Path(__file__).resolve().parent
STATIC_DIR = BASE_DIR / "static"


app = FastAPI(
    title="Bloom Home Services AI Assistant",
    description=(
        "Knowledge-grounded website assistant "
        "with HubSpot callback integration."
    ),
    version="1.0.0",
    redoc_url=None,
)


app.mount(
    "/static",
    StaticFiles(directory=STATIC_DIR),
    name="static",
)


class ChatRequest(BaseModel):
    """Validated visitor message."""

    message: str = Field(
        min_length=1,
        max_length=2000,
    )


@app.exception_handler(RequestValidationError)
async def validation_error_handler(
    request: Request,
    exc: RequestValidationError,
) -> JSONResponse:
    """Return validation errors without exposing submitted data."""

    return JSONResponse(
        status_code=422,
        content={
            "detail": "Please check your input and try again."
        },
    )


@app.get("/", include_in_schema=False)
def index() -> FileResponse:
    """Serve the browser-based chat interface."""

    return FileResponse(STATIC_DIR / "index.html")


@app.get("/api/health")
def health() -> dict[str, str]:
    """Report application availability, not provider readiness."""

    return {
        "status": "ok",
        "service": "bloom-ai-assistant",
    }


@app.post(
    "/api/chat",
    response_model=ChatResponse,
)
def chat_endpoint(
    request: ChatRequest,
) -> ChatResponse:
    """Process a message through the existing assistant."""

    return chat(request.message)


@app.post(
    "/api/callback",
    response_model=ChatResponse,
)
def callback_endpoint(
    request: CallbackRequest,
) -> ChatResponse:
    """Validate and submit callback details directly to CRM."""

    details = (
        f"{request.name} "
        f"{request.phone} "
        f"{request.best_time}"
    )

    risk = safety_topic(details)

    if risk:
        return ChatResponse(
            reply=ANSWERS[risk],
        )

    return submit_callback(request)

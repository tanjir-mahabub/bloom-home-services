
"""Minimal CLI for testing the Bloom assistant."""

import logging

from assistant import chat
from providers import configured_providers, ProviderUnavailable


def main() -> None:
    logging.basicConfig(
        level=logging.INFO,
        format="%(levelname)s: %(message)s",
    )

    # Avoid verbose third-party HTTP and SDK logging.
    logging.getLogger("httpx").setLevel(logging.WARNING)
    logging.getLogger("google_genai").setLevel(logging.WARNING)
    logging.getLogger("openai").setLevel(logging.WARNING)

    print("Bloom Home Services — AI Assistant")
    print("Type 'exit' to quit.\n")

    try:
        providers = configured_providers()
    except ProviderUnavailable:
        providers = []

    if providers:
        print(
            f"Configured providers: {', '.join(providers)}\n"
        )
    else:
        print(
            "No AI provider configured. "
            "Local safety responses remain available.\n"
        )

    while True:
        try:
            message = input("You: ").strip()

        except (EOFError, KeyboardInterrupt):
            print("\nGoodbye.")
            break

        if message.lower() in {"exit", "quit"}:
            print("Goodbye.")
            break

        response = chat(message)

        print(f"\nBloom: {response.reply}\n")


if __name__ == "__main__":
    main()

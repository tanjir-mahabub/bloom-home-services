
"""Minimal CLI for testing the Bloom assistant."""

import logging

from pydantic import ValidationError

from assistant import chat, submit_callback, safety_topic
from callback import CallbackRequest
from providers import configured_providers, ProviderUnavailable


def collect_callback() -> None:
    """Collect callback details locally without using an AI provider."""

    print("\nPlease provide your callback details.")
    print("Do not provide Medicare, bank or card numbers.")

    try:
        name = input("Full name: ").strip()
        phone = input("Phone: ").strip()
        best_time = input("Best time to call: ").strip()

        details = f"{name} {phone} {best_time}"

        if safety_topic(details):
            print(f"\nBloom: {chat(details).reply}\n")
            return

        request = CallbackRequest(
            name=name,
            phone=phone,
            best_time=best_time,
        )

    except ValidationError:
        print("\nBloom: Please enter valid callback details.\n")
        return

    except (EOFError, KeyboardInterrupt):
        print("\nCallback cancelled.")
        return

    response = submit_callback(request)

    print(f"\nBloom: {response.reply}\n")


def main() -> None:
    logging.basicConfig(
        level=logging.INFO,
        format="%(levelname)s: %(message)s",
    )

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

        if response.callback:
            try:
                choice = input(
                    "Request a callback now? (y/n): "
                ).strip().lower()

            except (EOFError, KeyboardInterrupt):
                print("\nGoodbye.")
                break

            if choice in {"y", "yes"}:
                collect_callback()


if __name__ == "__main__":
    main()

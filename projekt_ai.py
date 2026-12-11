from google import genai


client = genai.Client(api_key="kod_api")


def oblicz_srednia_ocen(oceny: list[float]) -> float:
    """Oblicza średnią arytmetyczną z podanej listy ocen."""
    if not oceny:
        return 0.0
    return round(sum(oceny) / len(oceny), 2)


chat = client.chats.create(
    model="gemini-3.5-flash",
    config={"tools": [oblicz_srednia_ocen]}
)

print("Agent gotowy! Wpisz 'wyjscie', aby zakonczyc.\n")

while True:
    pytanie = input("Ty: ")
    if pytanie.lower() in ["wyjscie", "exit", "quit"]:
        break
    
    odpowiedz = chat.send_message(pytanie)
    print(f"Agent: {odpowiedz.text}\n")

from openai import OpenAI
client = OpenAI()

while True:
    user_input = input("You: ")

    response = client.chat.completions.create(
        model="gpt-4.1",
        messages=[
            {"role": "user", "content": user_input}
        ]
    )

    print("Bot:", response.choices[0].message['content'])

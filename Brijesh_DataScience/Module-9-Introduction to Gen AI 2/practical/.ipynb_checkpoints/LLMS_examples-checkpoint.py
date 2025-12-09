from transformers import pipeline

# Load LLM
llm = pipeline(
    "text2text-generation",
    model="google/flan-t5-base",
    max_new_tokens=100
)

topic = "Tokyo"

prompt = f"""
Give me 1 interesting sentence about {topic}.
Then give me 1 fun fact about {topic}.
Each fact should be one sentence only.
"""

# Generate response
response = llm(prompt)[0]['generated_text']

print(response)

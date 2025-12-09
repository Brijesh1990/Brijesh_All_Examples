from transformers import pipeline
llm = pipeline("text2text-generation",
        model="google/flan-t5-base",
        max_new_tokens=100)
topic = "Tokyo"
prompt = f"""
    Give me 1 interesting sentence about {topic}
    then give me 1 fun fact about {topic}"""

    #Each fact should be one sentence only, numbered 1 to 3."
    #"""

response = llm(prompt)#[0]['generated_text']
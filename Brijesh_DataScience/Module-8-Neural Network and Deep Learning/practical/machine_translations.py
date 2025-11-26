from transformers import pipeline

# Load a pre-trained translation pipeline for English to German
# We use a model from Helsinki-NLP/Opus-MT which are efficient models.
translator = pipeline(
    "translation_en_to_de", 
    model="Helsinki-NLP/opus-mt-en-de"
)

english_text = "Natural Language Processing is a very important field in AI."

# Translate the text
result = translator(english_text)
german_text = result[0]['translation_text']

print(f"English: '{english_text}'")
print(f"German:  **'{german_text}'**")
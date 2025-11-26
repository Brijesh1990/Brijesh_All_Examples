import nltk
from nltk.tokenize import word_tokenize, sent_tokenize

# Example Text
text = "Hello Mr. Smith, how are you doing today? The weather is great, and NLP is fun!"

# 🅰️ Word Tokenization
words = word_tokenize(text)
print("--- Word Tokenization ---")
print(f"Original Text: {text}")
print(f"Tokens: {words}")
# Notice how NLTK intelligently separates punctuation, contractions ("are", "n't"), and "Mr."

print("\n")

# 🇧️ Sentence Tokenization
sentences = sent_tokenize(text)
print("--- Sentence Tokenization ---")
print(f"Original Text: {text}")
print(f"Sentences: {sentences}") 
# It correctly identifies the sentence boundaries, even after "Mr. Smith".
import nltk
from nltk.stem import WordNetLemmatizer

# Initialize the Lemmatizer
lemmatizer = WordNetLemmatizer()

words_to_analyze = ['running', 'runs', 'ran', 'better', 'largest']

print("--- Lemmatization ---")
for word in words_to_analyze:
    # 'v' is for verb, 'a' is for adjective. PoS tag is often needed for accurate lemmatization.
    lemma_verb = lemmatizer.lemmatize(word, pos='v') 
    lemma_adj = lemmatizer.lemmatize(word, pos='a')
    
    # If the default (noun) is used:
    lemma_default = lemmatizer.lemmatize(word) 
    
    # Demonstrate the difference for 'better' (adjective vs. default/noun)
    if word in ['better', 'largest']:
        print(f"Word: '{word}' -> Lemma (Adj): **'{lemma_adj}'**")
    elif word in ['running', 'runs', 'ran']:
        print(f"Word: '{word}' -> Lemma (Verb): **'{lemma_verb}'**")
    else:
        print(f"Word: '{word}' -> Lemma (Default): '{lemma_default}'")

print("\n")

# Stemming for comparison (using PorterStemmer)
from nltk.stem import PorterStemmer
stemmer = PorterStemmer()
print("--- Stemming (for comparison) ---")
for word in words_to_analyze:
    stem = stemmer.stem(word)
    print(f"Word: '{word}' -> Stem: '{stem}'") 
    # Notice 'better' becomes 'better' (no rule) and 'largest' becomes 'largest'
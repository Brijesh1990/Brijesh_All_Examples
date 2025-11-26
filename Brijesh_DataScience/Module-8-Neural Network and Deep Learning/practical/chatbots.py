def simple_chatbot(text):
    text = text.lower()
    
    # Intent 1: Greeting
    if "hello" in text or "hi" in text:
        return "Hello! How can I help you with your order today?"
        
    # Intent 2: Check Order Status
    elif "order status" in text or "where is my order" in text:
        return "Please provide your order number so I can check the status."
        
    # Default Response
    else:
        return "I'm sorry, I didn't quite catch that. Can you please rephrase your request?"

# Test the function
print(f"User: Where is my order?")
print(f"Bot: {simple_chatbot('Where is my order?')}")

print(f"User: Thanks, hello!")
print(f"Bot: {simple_chatbot('Thanks, hello!')}")
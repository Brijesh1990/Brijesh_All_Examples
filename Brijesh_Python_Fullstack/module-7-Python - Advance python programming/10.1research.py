import re

mystr = "My name is Brijesh" 

a = re.search("Brijesh", mystr)
b = re.search("test", mystr)
print(a)
print(b)
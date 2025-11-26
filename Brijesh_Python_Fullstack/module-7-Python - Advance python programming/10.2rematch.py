import re

mystr = "My name is brijesh" 

a = re.match("Brijesh", mystr)
b = re.match("test", mystr)
print(a)
print(b)
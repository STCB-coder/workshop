#this python file create a pattren that help you exploit it 


from pwn import *
pattren= cyclic(100, n=8)
print(pattren)
crash_value = 0x6161616161616165 
offset = cyclic_find(crash_value, n=8) 
print(f"Offset: {offset}")
#this is a prototipe there is some issue with it



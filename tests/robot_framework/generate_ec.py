from codecs import encode
from nacl.public import PrivateKey

nacl_keys = PrivateKey.generate()
public_key = encode(nacl_keys.public_key._public_key, 'base64').decode('utf-8')
private_key = encode(nacl_keys._private_key, 'base64').decode('utf-8')

f = open("ec.pub", "w+")
f.write(public_key.strip())
f.close()

f = open("ec.priv", "w+")
f.write(private_key.strip())
f.close()

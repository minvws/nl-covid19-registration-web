import json
import nacl.public

from nacl.encoding import Base64Encoder
from nacl.encoding import HexEncoder
from subprocess import call
import subprocess

class crypto_helpers:

    def __init__(self):
        self.test_audit_private_key = None
        self.test_audit_private_key = self.get_test_rawkey_from_file("ec.priv")

    def get_test_rawkey_from_file(self, keyfile):
        with open(keyfile, "r") as infile:
            rawkey = infile.read().strip()

        return rawkey

    def decrypt_test_value(self, value, private_key):
        box = nacl.public.SealedBox(private_key)
        # value_decrypted = box.decrypt(value, encoder=HexEncoder)
        value_decrypted = box.decrypt(value, encoder=Base64Encoder)
        return (
            value_decrypted.decode()
            if isinstance(value_decrypted, bytes)
            else value_decrypted
        )

    def decrypt_json_value(self, encrypted_value):
        info = self.decrypt_test_value(
            encrypted_value,
            nacl.public.PrivateKey(self.test_audit_private_key, encoder=Base64Encoder),
        )
        return info

    def decrypt_value(self, encrypted_value):
        # dit is voor de data in json 
        # eerste stap een Openssl cms encrypt (--cms-begin ---cms-end)
        # info = self.decrypt_test_value(
        #     encrypted_value,
        #     nacl.public.PrivateKey(self.test_audit_private_key, encoder=Base64Encoder),
        # )
        run_args = f"echo '{encrypted_value}' | openssl cms -decrypt -aes-256-cbc -inform pem -inkey hsm.key"
        res = subprocess.Popen(run_args, shell=True, stdout=subprocess.PIPE, stderr=subprocess.STDOUT)
        output = res.communicate()[0]
        return json.loads(output)

    def execute_in_shell(self, run_args="ls -l"):
        res = subprocess.Popen(run_args, shell=True, stdout=subprocess.PIPE, stderr=subprocess.STDOUT)
        output = res.communicate()[0]
        return output

    def decrypt_cms_blob(self, blob):
        key = open("key.txt", "r")
        return key.read()

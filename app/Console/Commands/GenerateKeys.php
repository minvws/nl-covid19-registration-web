<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;

class GenerateKeys extends Command
{
    private const FRONTEND_PUBKEY = 'FRONTEND_PUBKEY';
    private const DATABASE_AT_REST_KEY = 'DATABASE_AT_REST_KEY';
    private const RECIPIENT_CERTIFICATES = 'RECIPIENT_CERTIFICATES';
    private const ZKVI_PUBKEY_CLIENT = 'ZKVI_PUBKEY_CLIENT';
    private const BSN_MOCK_PRIVKEY = 'BSN_MOCK_PRIVKEY';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dev:generate-keys';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate keys to provision your .env file with on your local environment';

    private string $rootDir;
    private string $envFilePath;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        $this->rootDir = App::basePath();
        $this->envFilePath = App::environmentFilePath();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        if (!$hsmCertificatePath = realpath($this->rootDir . '/secrets/hsm.pem')) {
            $this->error("Missing certificate recipient file. Please run `make generate-keys-dev` instead.");
            exit;
        }

        if (!$yubiCertificatePath = realpath($this->rootDir . '/secrets/yubi.pem')) {
            $this->error("Missing certificate recipient file. Please run `make generate-keys-dev` instead.");
            exit;
        }

        $recipientCertificates = $hsmCertificatePath . "," . $yubiCertificatePath;

        $frontendKeyPair = sodium_crypto_box_keypair();
        $frontendPublicKey = base64_encode(sodium_crypto_box_publickey($frontendKeyPair));
        $frontendPrivateKey = base64_encode(sodium_crypto_box_secretkey($frontendKeyPair));
        file_put_contents($this->rootDir . '/secrets/frontend.pub', $frontendPublicKey);
        file_put_contents($this->rootDir . '/secrets/frontend.priv', $frontendPrivateKey);

        $zkviKeyPair = sodium_crypto_box_keypair();
        $zkviPublicKey = base64_encode(sodium_crypto_box_publickey($zkviKeyPair));
        $zkviPrivateKey = base64_encode(sodium_crypto_box_secretkey($zkviKeyPair));

        $databaseAtRestKey = base64_encode(random_bytes(SODIUM_CRYPTO_SECRETBOX_KEYBYTES));

        $vars = [
            self::DATABASE_AT_REST_KEY => $databaseAtRestKey,
            self::FRONTEND_PUBKEY => $frontendPublicKey,
            self::RECIPIENT_CERTIFICATES => $recipientCertificates,
            self::ZKVI_PUBKEY_CLIENT => $zkviPublicKey,
            self::BSN_MOCK_PRIVKEY => $zkviPrivateKey,
        ];

        file_put_contents(
            $this->envFilePath,
            $this->addValuesToEnvFile($vars, $this->getEnvVars())
        );

        return 0;
    }

    private function getEnvVars(): string
    {
        $envVars = file_get_contents($this->envFilePath);
        if ($envVars === false) {
            $this->error('Could not load .env file. Does it exist?');
            exit;
        }

        return $envVars ?: '';
    }

    private function replaceKeyValueInEnv(string $var, string $key, string $env): string
    {
        $newEnv = preg_replace(
            "/$var=(.*)/",
            sprintf('%s="%s"', $var, $key),
            $env
        );

        if (!is_string($newEnv)) {
            return '';
        }

        return $newEnv;
    }

    private function addValuesToEnvFile(array $varMap, string $envVars): string
    {
        if (count($varMap) === 0) {
            return $envVars;
        }

        $varName = array_key_first($varMap);
        $value = array_shift($varMap);

        $envVars = $this->replaceKeyValueInEnv((string) $varName, (string)$value, $envVars);
        return $this->addValuesToEnvFile($varMap, $envVars);
    }
}

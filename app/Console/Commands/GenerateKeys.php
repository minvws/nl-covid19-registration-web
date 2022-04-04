<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateKeys extends Command
{
    private const PUBKEY_CLIENT = 'PUBKEY_CLIENT';
    private const LOCAL_KEY = 'LOCAL_KEY';
    private const RECIPIENT_CERTIFICATES = 'RECIPIENT_CERTIFICATES';
    private const CERTIFICATE_HSM_TEST = 'CERTIFICATE_HSM_TEST';
    private const CERTIFICATE_YUBI_TEST = 'CERTIFICATE_YUBI_TEST';
    private const KEY_HSM_TEST = 'KEY_HSM_TEST';
    private const KEY_YUBI_TEST = 'KEY_YUBI_TEST';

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

    /**
     * @var string
     */
    private $rootDir;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        $this->rootDir = dirname(__FILE__, 4);
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        if (!$hsmCertificatePath = realpath($this->rootDir . '/env/hsm.pem')) {
            $this->error("Missing certificate recipient file. Please run `make generate-keys-dev` instead.");
            exit;
        }

        if (!$yubiCertificatePath = realpath($this->rootDir . '/env/yubi.pem')) {
            $this->error("Missing certificate recipient file. Please run `make generate-keys-dev` instead.");
            exit;
        }

        $testHsmKeyPath = realpath($this->rootDir . '/env/hsm.key');
        $testYubiKeyPath = realpath($this->rootDir . '/env/yubi.key');
        $recipientCertificates = $hsmCertificatePath . "," . $yubiCertificatePath;

        $keyPair = sodium_crypto_box_keypair();
        $publicKey = base64_encode(sodium_crypto_box_publickey($keyPair));
        $privateKey = base64_encode(sodium_crypto_box_secretkey($keyPair));
        file_put_contents($this->rootDir . '/env/ec.pub', $publicKey);
        file_put_contents($this->rootDir . '/env/ec.priv', $privateKey);

        $vars = [
            self::LOCAL_KEY => $privateKey,
            self::PUBKEY_CLIENT => $publicKey,
            self::RECIPIENT_CERTIFICATES => $recipientCertificates,
            self::CERTIFICATE_HSM_TEST => $hsmCertificatePath,
            self::CERTIFICATE_YUBI_TEST => $yubiCertificatePath,
            self::KEY_HSM_TEST => $testHsmKeyPath,
            self::KEY_YUBI_TEST => $testYubiKeyPath,
        ];

        file_put_contents(
            $this->rootDir . '/.env',
            $this->addValuesToEnvFile($vars, $this->getDistributedEnvVars())
        );

        return 0;
    }

    private function getDistributedEnvVars(): string
    {
        if (!$exampleEnvPath = realpath($this->rootDir . '/.env.example')) {
            $this->error('Could not find .env.example file. Was it deleted?');
            exit;
        }

        $envVars = file_get_contents($exampleEnvPath);
        return $envVars ? $envVars : '';
    }

    private function concatenateKey(string $var, string $key, string $env): string
    {
        return str_replace(
            $var . '= ',
            sprintf('%s="%s"', $var, $key),
            $env
        );
    }

    private function addValuesToEnvFile(array $varMap, string $envVars): string
    {
        if (count($varMap) === 0) {
            return $envVars;
        }

        $varName = array_key_first($varMap);
        $value = array_shift($varMap);

        $envVars = $this->concatenateKey((string) $varName, (string)$value, $envVars);
        return $this->addValuesToEnvFile($varMap, $envVars);
    }
}

# App name and mode. Can be 'BRBA|ZKVI|BRBA-SIGNUP'.
APP_NAME=BRBA
APP_MODE=BRBA
# APP_MODE=BRBA-SIGNUP
# APP_MODE=ZKVI

FEAT_DOSSIER_CREATE=true                # Enables dossier create feature
FEAT_VACCINATION_CREATE=true            # Enables vaccination create feature

APP_ENV=local                           # Current running enviroment. Could be 'local|staging|production'.
APP_KEY=                                # Secret key used for generic laravel encryption
APP_DEBUG=true                          # Set to true to enable debug messages
APP_URL=http://localhost                # URL to connect to

LOG_CHANNEL=stack                       # Channel for logging. Set to stack for stacked logging
LOG_LEVEL=debug                         # Level of logging.

# Database connection information
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=harrie_3
DB_USERNAME=
DB_PASSWORD=
DB_SSLMODE=prefer                       # Set to "require" for SSL

BROADCAST_DRIVER=log
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=false

MAIL_MAILER=log

BCRYPT_ROUNDS=13                        # Rounds of password hashing

PUBKEY_CLIENT=                          # X25519 public key (base64 string)
LOCAL_KEY=                              # 32 Random bytes (base64 string)
RECIPIENT_CERTIFICATES=                 # X509 certificates recipients (full path to files seperated by comma ,)

# Harrie-12 connectivity
BSN_ENDPOINT=                           # URI of monster / harrie-12, e.g. https://monster:5000
BSN_TOKEN=                              # Token that is used to authenticate to H12
BSN_SSL_CERTIFICATE=                    # Client certificate file for connecting to TLS on H12
BSN_SSL_KEY=                            # Client certificate key for connecting to TLS on H12
BSN_SSL_CA=                             # CA file from H12

BSN_MOCK=true
BSN_MOCK_PRIVKEY=rdWT0BCp2TUETovIxzx7s2Zl1pRNC2ZqaO8mhwwI9Ww=
ZKVI_PUBKEY_CLIENT=y+gGuU9/eZ8eqNNMZ3XydWaI6ox+YiamhQCr3ZtE6io=

# audit trail inspections keys
# This is the private key used to decrypt the response data coming from harrie-5:
# Must be base64 encoded
AUDITS_KEY=

# This is the public key used to encrypt the response data to harrie-5
# Must be base64 encoded
AUDITS_PUBLIC_KEY=

INSPECTIONS_KEY=
INSPECTIONS_PUBLIC_KEY=

#
# OPTIONAL CONFIGURATION PARAMETERS
#

# IDLE_TIMEOUT=7200                     # Logout session after two hours
# IDLE_COUNTDOWN=30                     # Notify about logging out for 30 seconds
# IDLE_TIMER=300                        # Start checking for notification after 5 minutes idle
# IDLE_POLLING=30                       # Poll for notifications every 30 seconds

CERTIFICATE_HSM_TEST=                   # X509 certificate unit testing (file)
KEY_HSM_TEST=                           # RSA private key (file)

CERTIFICATE_YUBI_TEST=                  # X509 certificate unit testing (file)
KEY_YUBI_TEST=                          # RSA private key (file)

UZI_DOMAIN=                             # domain of UZI pas

# Set to true when you want the admin to be able to log in multiple sessions at once. For testing only.
#SESSION_ALLOW_MULTI_ADMIN=false

# Set to false if no strict CA check is needed. For teting only.
UZI_STRICT_CA_CHECK=true

# Passphrase for HMAC when generating user's profile id
PROFILE_PASSPHRASE=

# Feature flags per path (see PathFeatureFlaggingService class doc)
FEAT_INSPECTION_REQUESTS=true

# Domains that are allowed in the referer check when changing language
WHITELIST_DOMAINS_REFERERS=

# Uzi pilot config
UZI_PILOT_OIDC_CLIENT_ENABLED=false
UZI_PILOT_OIDC_CLIENT_ISSUER=
UZI_PILOT_OIDC_CLIENT_ID=
UZI_PILOT_OIDC_CLIENT_KEY_PATH=

# Notification config, here you can specify multiple email adresses of users, delimited by a comma. That will be able to create general notifications.
NOTIFICATION_USERS=

# Uzi pilot stats when in BRBA mode
LOGIN_STATS_ENABLED=true
LOGIN_STATS_UZIPILOT_ENABLED=false
LOGIN_STATS_UZIPILOT_AUTH_ENABLED=false
LOGIN_STATS_UZIPILOT_AUTH_USER=
LOGIN_STATS_UZIPILOT_AUTH_PASSWORD=     # Here you can specify a bcrypt hash

# Following env vars are used for the 'BRBA-SIGNUP' mode
BAG_MOCK=true
BAG_TOKEN=                              # Token for api.bag.kaaster.nl, when you have a token, you need to set BAG_MOCK to false

KVK_MOCK=true
KVK_APIKEY=                             # API key for kvk.nl, when you have a key, you need to set KVK_MOCK to false
KVK_CERT=false                           # Verify certificate https://docs.guzzlephp.org/en/stable/request-options.html


AUDIT_DBLOG_ENABLED=false
AUDIT_SYSLOG_ENABLED=false
AUDIT_RABBITMQ_ENABLED=true

# RabbitMQ connection
RABBITEVENTS_ENABLED=true
RABBITEVENTS_LOG_ENABLED=true
RABBITEVENTS_PREFIX=brba
RABBITEVENTS_HOST=127.0.0.1
RABBITEVENTS_PORT=5672
RABBITEVENTS_USER=guest
RABBITEVENTS_PASSWORD=guest
RABBITEVENTS_VHOST=/

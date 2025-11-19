# K6 load testing suite

Create your .env file:

```bash
    cp .env.dist .env
```

Make sure you created an admin user that we can use to bootstrap the tests. Set the correct values in the .env file.

Install packages:

```bash
    npm install
```

Build the k6 bundle, and run it:

```bash
    npm run bundle
    npm run k6
```

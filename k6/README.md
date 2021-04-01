# K6 load testing suite

Create your .env file:

    $ cp .env.dist .env
    
Make sure you created an admin user that we can use to bootstrap the tests. Set the correct values in the .env file.
      
Install pacakges:
        
    $ npm install
    
Build the k6 bundle, and run it:
    
    $ npm run bundle
    $ npm run k6

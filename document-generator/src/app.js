'use strict'

import express    from 'express';
import bodyParser from 'body-parser';
import * as ejs   from 'ejs';

import router     from './routes/index.js';
import config     from './config/index.js';
import models     from './database/models/index.js';
import sequelizeInstance from './database/instance/sequelize.js';

await sequelizeInstance.sync()

const app = express()

app.use((req, res, next) => {
  res.header("Access-Control-Allow-Origin", "*");
  res.header("Access-Control-Allow-Headers", "Origin, X-Requested-With, Content-Type, Accept, Authorization");
  next();
});

app.set('views', 'src/resources/views');
app.set('view engine', 'html');
app.engine('html', ejs.renderFile);

app.use(express.static('storage/tmp'));
app.use(express.static('src/resources/assets/css'));
app.use(express.static('src/resources/assets/js'));
app.use(express.static('src/resources/assets/images'));

app.use(bodyParser.urlencoded({ extended: false }));
app.use(bodyParser.json());



app.get( "/", async ( req, res ) => {
  res.render( "index", {
    title: config.name,
  });
});

app.get( "/designer/land-ownership-confirmation", async ( req, res ) => {
  const data = {
    title: config.name,
    letterHeadURL: config.host + '/letter-head.jpg',
    signature: config.host + '/signature.png',
    recipient: 'Jairos Nyirenda',
    recipient_address: 'Ndirande, Ndirande',
    date: '',
    plots: '',
    sites : '',
  };
  res.render( "pdf/land-ownership-confirmation", data);
});

app.use('/api/', router)

export default app;

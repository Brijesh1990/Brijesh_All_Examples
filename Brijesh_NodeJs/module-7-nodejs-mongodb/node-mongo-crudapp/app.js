const express=require("express");
const mongoose=require("mongoose");
const items=require('./models/item'); //import item collection or Model
const user=require('./models/user'); //import user collection or Model
const contact=require('./models/contact'); //import contact collection or Model
const category=require('./models/category'); //import category collection or Model
const product=require('./models/products'); //import products collection or Model

// import body-parser
const bodyParser = require("body-parser"); //check form submission on server
const dotenv=require('dotenv');
const app=express();

// pass a flash messages 
const session = require('express-session');
const flash = require('connect-flash');
const item = require("./models/item");
app.use(session({
    secret: 'yourSecret',
    resave: false,
    saveUninitialized: true
}));
app.use(flash());
// Make flash messages available in all templates
app.use(function(req, res, next){
    res.locals.success_msg = req.flash('success_msg');
    res.locals.error_msg = req.flash('error_msg');
    next();
});


// add middleware 
app.use(bodyParser.urlencoded({extended:true}));
// set routing ejs engine  list of temp engine (ejs or pug or html or jade )
app.set('view engine','ejs'); 
// mongo db connection with localhost
// mongoose.connect('mongodb://localhost:27017/crudAppDB',{useNewUrlParser:true,useUnifiedTopology:true})
// .then(()=>console.log('Your applications successfully connected with database'))
// .catch(err=>console.log('Could not connect with MongoDb....',err));

// ID address IP4 or IP6
mongoose.connect('mongodb://127.0.0.1:27017/crudAppDB',{useNewUrlParser:true,useUnifiedTopology:true})
.then(()=>console.log('Your applications successfully connected with database'))
.catch(err=>console.log('Could not connect with MongoDb....',err));

// setting ur applications Routing

// Home page routing here and display the items
app.get('/',async(req,res)=>{
// display items  
const shwItems=await items.find(); 
res.render('index',{shwItems});
});

// show and go at home page
app.get('/new',async(req,res)=>{
res.render('new');
});


//create a new items routing 
app.post('/new',async(req,res)=>{
// stored each name inside of variables 
const {name,description}=req.body;
const newItem=new items({name,description});
await newItem.save();
// pass a flash messages
req.flash('success_msg', 'Item added successfully!');
res.redirect('/');
})


// create a routing for edit data from tables 
app.get('/edit/:id',async(req,res)=>{
    const item= await items.findById(req.params.id);
    res.render('edit',{item});
});

//create a routing for update data from tables 
app.post('/edit/:id',async(req,res)=>{
    const{name,description} =req.body;
    await item.findByIdAndUpdate(req.params.id,{name,description});
    // pass a update ,messages
     req.flash('success_msg', 'Item Updated successfully!');
    res.redirect('/');
})
// create a routing for delete data from tables 
app.get('/delete/:id',async(req,res)=>{
    await item.findByIdAndDelete(req.params.id);
    // pass a flash messages
    req.flash('success_msg', 'Item deleted successfully!');
    res.redirect('/');
})

// start app server 
app.listen(3000,()=>{console.log('Server is running on http://localhost:3000');

});



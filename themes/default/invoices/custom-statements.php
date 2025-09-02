<style>


.pop-main-div {

  display: flex;
  justify-content: center;
}

.pop-main-div h1 {

        border-bottom: 1px solid black;
    text-align: center;
    margin: 0;
        font-family: 'Open Sans' !important;
    padding: 15px;
}
.border-black {

  border: 1px solid black;
  width:70%;
}

.pop-main-div ul {
 border-right: 1px solid black;
    max-height: 150px;
    overflow-x: auto;
    list-style-type: none;
        font-family: 'Open Sans' !important;
}
.on-select {

        text-align: center;
    padding: 2px;
}

.on-select a {
    color: black;
        font-family: 'Open Sans' !important; }

        .on-select.new-close a { 

                color: red;
    text-align: right;
    display: block;
    line-height: 25px;
    padding-right: 15px;
    border: 1px solid black;
    font-size: 18px;
        }
.bottom-content {

          padding: 10px 40px;
    display: flex;
    padding-right: 0px;
}

.bottom-content label {

      width: 8%;
       font-family: 'Open Sans' !important;
}

.bottom-content input {

width: 100%;
font-family: 'Open Sans' !important;
}

.bottom-button {

   display: flex;
    align-items: center;
    padding: 15px;"
}
.open-sans {
font-family: 'Open Sans' !important;
}

.bottom-textarea {

    padding-top: 2%;
    padding-bottom: 2%;
    padding-left: 10%;
}
.bottom-button a {

   color:black;
}

.pop-main-div ul li:hover {

    background-color:#FFFF00;
} 
 </style>



<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <title>Page HTML</title>
      <link rel="stylesheet" type="text/css" media="screen" href="bootstrap.css" />
   </head>
   <body>
      <div class="pop-main-div container">
      <div class="border-black" >

         <div class="row">
                  <h1>Custom Statements </h1>
            <div class="col-md-70">
               <ul>
                  <li> Christmas Message</li>
                  <li> Holiday Message </li>
                  <li> Thanksgiving Message </li>
                  <li> Standard Message </li>
                  <li>  Higgs Message</li>
                  <li>  Lows Message</li>
                  <li>  Sam's Message</li>
                  <li>  Political Message</li>
               </ul>
            </div>
            <div class="col-md-30">
               <div class="on-select new-close"> 
                  <a href="#">x </a>
               </div>
               <div class="on-select"> 
                  <a href="#">Select </a>
               </div>
               <div class="on-select"> 
                  <a href="#">Cancel </a>
               </div>
               <div class="on-select"> 
                  <a href="#">Add New </a>
               </div>
               <div class="on-select"> 
                  <a href="#">Edit </a>
               </div>
               <div class="on-select"> 
                  <a href="#">Delete </a>
               </div>
            </div>

            <div class="row">

                    <div class="col-md-80">
                    
                    <div class="bottom-content"> 
                <label class="open-sans">Title: </label>    <input type="text" placeholder="News Text" class="open-sans" >
                    
                    
                     </div>
                    
                     </div>

                         <div class="col-md-20">
                    
                    <div class="bottom-button"> 
                    <a href="#">Save </a>
                    
                    
                     </div>
                    
                     </div>
             </div>


         </div>
        
         
            <div class="row">

                    <div class="col-md-98">
                    
                    <div class="bottom-textarea" > 
            
                    <textarea col="5" row="10" style=" width: 100%;" class="open-sans"></textarea>
                     </div>
                    
                     </div>

             </div>

         </div>
      </div>
   </body>
</html>
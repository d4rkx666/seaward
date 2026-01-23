<!DOCTYPE html>
<html>
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="style/style.css" rel="stylesheet">
      <link href="style/style_form.css" rel="stylesheet">
      <link href="style/style_mobile.css" rel="stylesheet">
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
      <link href="https://fonts.cdnfonts.com/css/helvetica-neue-55" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
      <script src="js/menuAction.js"></script>
      <title>Contact</title>
   </head>
   <body>
      <div class="container-fluid">
         <!-- BODY-->
         <div class="row align-self-center">

            <?php
               include("header.html");
            ?>

            <!--right section-->
            <section class="col-12 col-sm-9" style="background-color: white;">
               <div class="p-5 d-grid gap-5">
                  <?php include("pages/contact_page.html"); ?>
               </div>     
               <?php  include("footer.html"); ?>
            </section>
         </div>
      </div>
   </body>
</html>
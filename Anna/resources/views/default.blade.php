<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Anna</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.4.1/css/bootstrap.min.css"
      integrity="sha256-L/W5Wfqfa0sdBNIKN9cG6QA5F2qx4qICmU2VgLruv9Y="
      crossorigin="anonymous"
    />

    <link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon.png">
    <link rel="apple-touch-icon" sizes="48x48" href="images/anna.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">
    <link rel="manifest" href="images/site.webmanifest">
    <link rel="mask-icon" href="images/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/material-design-icons/3.0.1/iconfont/material-icons.min.css"
      integrity="sha256-x8PYmLKD83R9T/sYmJn1j3is/chhJdySyhet/JuHnfY="
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="/Anna/resources/css/style.css" />
    <script src="https://cdn.jsdelivr.net/npm/pdfjs-dist@2.4.456/build/pdf.min.js"></script>

    <style type="text/css">
    .calicon{
      content: url(images/calendar.svg);
      height: 60px;
      width: 60px;
      padding: 5px 0px 5px 5px;
      margin: 5px 3px 5px 0px;

    }
    .pdficon{
      content: url(images/file.svg);
      height: 60px;
      width: 60px;
      padding: 5px 0px 5px 5px;
      margin: 5px 3px 5px 0px;
    }

    </style>
  </head>

  <body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-darkblue fixed-top">
      <div class="annaframe">
        <img src="images/woman.png" class="anna-icon">
      </div>
      <a class="navbar-brand anna" href="#">Anna</a>
      <button class="helpbutton sideMenuToggler2" type="button">
        <img src="images/question-circle.svg" class="filter-grey nav-tog-icon">
      </button>
      <button class="navbar-toggler sideMenuToggler bellybutton" type="button">
        <img src="images/bell.svg" class="filter-grey nav-tog-icon">
      </button>
    </nav>

    @yield('content')


      <div class="chat-wrapper" id="chatwrap">
      </div>

      <div class="input-wrapper">
        <form>
            {{ csrf_field() }}
            <textarea oninput="auto_grow(this)" rows="1" name="message" class="form-control chat-input" id="message" placeholder="Schreibe eine Nachricht"></textarea>
            <button type="submit" class="btn btn-default send bg-darkblue" id="send">
              <img src="{{ URL::to('/images/paper-plane.svg') }}" id="plane" class="filter-white"></img>
            </button>

        </form>
      </div>

      <script
        src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"
        integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo="
        crossorigin="anonymous">
      </script>
      <script
        src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.4.1/js/bootstrap.bundle.min.js"
        integrity="sha256-OUFW7hFO0/r5aEGTQOz9F/aXQOt+TwqI1Z4fbVvww04="
        crossorigin="anonymous">
      </script>
      <script
        src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-slimScroll/1.3.8/jquery.slimscroll.min.js"
        integrity="sha256-qE/6vdSYzQu9lgosKxhFplETvWvqAAlmAuR+yPh/0SI="
        crossorigin="anonymous">
      </script>
      <script src="/Anna/resources/js/frontend.js"></script>

  </body>
</html>

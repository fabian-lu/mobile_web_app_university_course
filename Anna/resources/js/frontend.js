
// JQuery Document Ready
$(document).ready(function() {

  // Notification Center Slide In/Out
  $('.sideMenuToggler').on('click', function() {
    $('.wrapper').toggleClass('active');
  });

  // Hilfe-Center Silde In/Out
  $('.sideMenuToggler2').on('click', function() {
    $('.wrapper2').toggleClass('active');
  });

  // Begrüßung
  var ranNum = Math.floor(Math.random() * 3);
  if(ranNum == 0){
    isTyping();
    setTimeout(addBotBubble, 1600, "Hey ich bin Anna 😉! \nDu kannst mir Fragen zu deinem Studienalltag stellen.");
  }
  if(ranNum == 1){
    isTyping();
    setTimeout(addBotBubble, 1600, "Hi ich bin Anna deine digitale Assistentin. 🙋Stelle mir eine Frage! 😉");
  }
  if(ranNum == 2){
    isTyping();
    setTimeout(addBotBubble, 1600, "Hey ich bin Anna! 🙋 Wie kann ich dir behilflich sein?");
  }


  // Nachfrage, wenn Benzter länger nicht tippt
  var idleSeconds = 30;

    $(function idleCheck(){
      var idleTimer;
      function resetTimer(){
        clearTimeout(idleTimer);
        idleTimer = setTimeout(whenUserIdle,idleSeconds*1000);
      }
      $(document.body).bind('keydown',resetTimer);
    });

    function whenUserIdle(){
      var ran = Math.floor(Math.random() * 3);
      if(ran == 0){
        isTyping();
        setTimeout(addBotBubble, 1600, "Hast du noch eine Frage? 😊");
      }
      if(ran == 1){
        isTyping();
        setTimeout(addBotBubble, 1600, "Kann ich dir noch bei etwas anderem helfen? 😊");
      }
      if(ran == 2){
        isTyping();
        setTimeout(addBotBubble, 1600, "Hey bist du noch da? 😉");
      }
    }


    // AJAX Setup
    $.ajaxSetup({
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

    // Erste AJAX Post Request beim Laden der Seite für die anstehenden Veranstaltungen
    $.ajax({
       type:'POST',
       url: "onLoad",
       success:function(data){

         // Bevorstehende Veranstaltungen ausgeben
         addUpcoming(data.etime1, data.esub1, data.todayString, data.upcomingString, data.todaycount);

       }
    });

    // Zweite AJAX Post Request für Notification Center
    $(".bellybutton").click(function(e){
      e.preventDefault();

        $.ajax({
           type:'POST',
           url: "onLoad",

           success:function(data){

             // Bevorstehende Veranstaltungen und Prüfungen aktualisieren
             updateCalendar(data.eday1, data.etime1, data.esub1, data.eday2, data.etime2, data.esub2, data.eday3, data.etime3, data.esub3);
             updateExams(data.exdate1, data.extime1, data.exname1, data.exreg1, data.exdate2, data.extime2, data.exname2, data.exreg2);

           }
        });
    });

    // Dritte AJAX Post Request für Wetter
    $.ajax({
       type:'POST',
       url: "weather",

       success:function(data){

         // Wetter ausgeben
         setTimeout(isTyping, 5500)
         setTimeout(addCalBubble, 7100, data.weather);
       }
    });

    // Vierte AJAX Post Request für den Chat-Input
    $(".send").click(function(e){

        e.preventDefault();

        var message = $('textarea#message').val();


        $.ajax({
           type:'POST',
           url: "chatInput",

           data:{message:$('textarea#message').val()},
           success:function(data){

             // User-Message ausgeben
             addUserBubble(data.message);

             // Typing Bubbles
             setTimeout(isTyping, 400);

             // Antwort-Text zurückgeben
             setTimeout(addBotBubble, 2000, data.fulfilment);

             // Bei Bedarf Map ausgeben
             if(data.hasOwnProperty('lat') && data.hasOwnProperty('lon')){
               setTimeout(addMap, 2400, data.lat, data.lon);
             }

             // Bei Bedarf ics ausgeben
             if(data.hasOwnProperty('startdate') && data.hasOwnProperty('starttime') && data.hasOwnProperty('enddate') && data.hasOwnProperty('endtime') && data.hasOwnProperty('title') && data.hasOwnProperty('location')){
               setTimeout(addCalendar, 2400, data.startdate, data.starttime, data.enddate, data.endtime, data.title, data.location);
             }

             // Bei Bedarf PDF ausgeben
             if(data.hasOwnProperty('dlink')){
                  setTimeout(addPDF, 2400, data.dlink);
             }

             // Bei Bedarf Video ausgeben
             if(data.hasOwnProperty('vlink')){
                  setTimeout(addVideo, 2400, data.vlink);

             }
           }
        });

      });

});

// Timer für Proaktive Nachrichten, bekommt Uhrzeit von nächster Veranstaltung und den Titel
function timeDifference(time, name){

  var today = new Date();
  var dd = String(today.getDate()).padStart(2, '0');
  var mm = String(today.getMonth() + 1).padStart(2, '0');
  var yyyy = today.getFullYear();

  var dateString = mm + "/" + dd + "/" + yyyy + " " + time;


  var now = new Date();
  var eventtime = new Date(dateString);
  var soon = new Date(eventtime);

  var eventtimer = soon-now;

  // Je zu welchem Zeitpunkt der Nutzer die Seite lädt werden unterschiedliche Timer gestellt mit 15, 10 und 5 Minuten vorlauf
  if(eventtimer > 900000){
    var eventtimer = soon-now - 15 * 60000;
    var messageString = "In 15 Minuten startet deine Veranstaltung " + name + ".";
  }
  else if(eventtimer > 600000){
    var eventtimer = soon-now - 10 * 60000;
    var messageString = "In 10 Minuten startet deine Veranstaltung " + name + ".";
  }
  else if(eventtimer > 300000){
    var eventtimer = soon-now - 5 * 60000;
    var messageString = "In 5 Minuten startet deine Veranstaltung " + name + ".";
  }
  else if (eventtimer > 0){
    var messageString = "Du hast jetzt " + name + ".";
  }

  // Ausgabe aufrufen
  if(eventtimer > 0){
    setTimeout(addCalBubble, eventtimer, messageString);
  }

}

// Kalender im Notification Center aktualisieren
function updateCalendar(eday1, etime1, esub1, eday2, etime2, esub2, eday3, etime3, esub3){
  document.getElementById('etime1').innerHTML = eday1 + " <br> " + etime1;
  document.getElementById('esub1').innerHTML = " <strong> " + esub1 + " </strong> " + "<br>";
  document.getElementById('etime2').innerHTML = eday2 + " <br> " + etime2;
  document.getElementById('esub2').innerHTML = " <strong> " + esub2 + " </strong> " + "<br>";
  document.getElementById('etime3').innerHTML = eday3 + " <br> " + etime3;
  document.getElementById('esub3').innerHTML = " <strong> " + esub3 + " </strong> " + "<br>";
}

// Bevorstehende Prüfungen im Notification Center aktualisieren
function updateExams(exday1, extime1, exsub1, exreg1, exday2, extime2, exsub2, exreg2){
  var angemeldet1 = "❌ noch nicht angemeldet";
  var angemeldet2 = "❌ noch nicht angemeldet";

  if(exreg1 == true){
    var angemeldet1 = "✅ angemeldet";
  }
  if(exreg2 == true){
    var angemeldet2 = "✅ angemeldet";
  }

  document.getElementById('extime1').innerHTML = exday1 + " <br> " + extime1;
  document.getElementById('exsub1').innerHTML = " <strong> " + exsub1 + " </strong> " + angemeldet1;
  document.getElementById('extime2').innerHTML = exday2 + " <br> " + extime2;
  document.getElementById('exsub2').innerHTML = " <strong> " + exsub2 + " </strong> " + angemeldet2;
}

// Chat-Ausgabe der bevorstenden Veranstaltungen und timeDifference aufrufen
function addUpcoming(etime1, esub1, todayString, upcomingString, todaycount){

    if(upcomingString == ""){
      setTimeout(isTyping, 2000);
      setTimeout(addCalBubble, 3600, todayString);
      timeDifference(etime1, esub1);
    }
    else {
      setTimeout(isTyping, 2000);
      setTimeout(addCalBubble, 3600, todayString);
      setTimeout(isTyping, 3700);
      setTimeout(addCalBubble, 5300, upcomingString);
    }


}

// Anfrage des Nutzers ausgeben
function addUserBubble(message){

      var div = document.createElement('div');
      var p = document.createElement('p');
      var breakdiv = document.createElement('div');
      p.innerHTML = message;
      document.getElementById('message').value = "";
      document.getElementById('message').style.height = "35px";
      p.className = 'message-user';
      breakdiv.className = 'breakdiv';
      div.appendChild(p);
      div.className = 'chat-user';

      document.getElementsByClassName('chat-wrapper')[0].appendChild(div);
      document.getElementsByClassName('chat-wrapper')[0].appendChild(breakdiv);

      $('html, body').animate({
        scrollTop: $("#chatwrap").offset().top + $("#chatwrap")[0].scrollHeight
      }, 500);

}


// Typing Indicatio
function isTyping(){
  var div = document.createElement('div');
  var span1 = document.createElement('span');
  var span2 = document.createElement('span');
  var span3 = document.createElement('span');
  div.className = 'typing-indicator';
  div.appendChild(span1);
  div.appendChild(span2);
  div.appendChild(span3);
  document.getElementsByClassName('chat-wrapper')[0].appendChild(div);
  setTimeout(removeTyping, 1500);

  function removeTyping(){
    document.getElementsByClassName('chat-wrapper')[0].removeChild(div);
  }

}

// Typing indicator wieder entfernen
function removeTyping(){
  var div = getElementsByClassName('typing-indicator');
  document.getElementsByClassName('chat-wrapper')[0].removeChild(div);

}

// Antwort des Chat-Bots ausgeben
function addBotBubble(answer){

      var div = document.createElement('div');
      var p = document.createElement('p');
      var breakdiv = document.createElement('div');
      p.innerHTML = answer;
      p.className = 'message-bot';
      breakdiv.className = 'breakdiv';
      div.appendChild(p);
      div.className = 'chat-bot';

      document.getElementsByClassName('chat-wrapper')[0].appendChild(div);
      document.getElementsByClassName('chat-wrapper')[0].appendChild(breakdiv);

      $('html, body').animate({
        scrollTop: $("#chatwrap").offset().top + $("#chatwrap")[0].scrollHeight
    }, 500);

}

// Rote proaktive Nachrichten ausgeben
function addCalBubble(answer){

      var div = document.createElement('div');
      var p = document.createElement('p');
      var breakdiv = document.createElement('div');
      p.innerHTML = answer;
      p.className = 'message-bot';
      breakdiv.className = 'breakdiv';
      div.appendChild(p);
      div.className = 'chat-bot bg-darkred no-border';

      document.getElementsByClassName('chat-wrapper')[0].appendChild(div);
      document.getElementsByClassName('chat-wrapper')[0].appendChild(breakdiv);

      $('html, body').animate({
        scrollTop: $("#chatwrap").offset().top + $("#chatwrap")[0].scrollHeight
    }, 500);

}

// Nach jeder Bubble Div für Formatierung generieren
function addBreakDiv(){
  var breakdiv = document.createElement('div');
  breakdiv.className = 'breakdiv';
  document.getElementsByClassName('chat-wrapper')[0].appendChild(breakdiv);
}

// Text-Input wächst automatisch auf maximal 3 Zeilen
function auto_grow(element) {
    element.style.height = "5px";
    element.style.height = (element.scrollHeight)+"px";
}

// Map-iFrame ausgeben
function addMap(lat, lon) {
  var link = "https://www.openstreetmap.org/export/embed.html?bbox="
  var final = link.concat(lon, "%2C", lat, "&amp;layer=mapnik");
  var iframe = document.createElement('iframe');
  iframe.className = "mapframe";
  iframe.src = final;
  document.getElementsByClassName('chat-wrapper')[0].appendChild(iframe);
  addBreakDiv();
}

// Video ausgeben
function addVideo(vlink){
  var final = "videos/brosenne.mp4"
  var video = document.createElement('video');
  video.className = "video";
  video.src = vlink;
  video.type = "video/mp4";
  video.autoplay = true;
  video.controls = true;
  document.getElementsByClassName('chat-wrapper')[0].appendChild(video);
  addBreakDiv();
}

// ics Link ausgeben
function addCalendar(startdate, starttime, enddate, endtime, title, location){
  var link = "data:text/calendar;charset=utf8,BEGIN:VCALENDAR%0AVERSION:2.0%0ABEGIN:VEVENT%0AURL:%0ADTSTART:";
  var final = link.concat(startdate, "T", starttime, "00Z%0ADTEND:", enddate,"T", endtime, "00Z%0ASUMMARY:", "Z%0ASUMMARY:", title, "%0ADESCRIPTION:%0ALOCATION:", location, "%0AEND:VEVENT%0AEND:VCALENDAR");
  var div = document.createElement('div');
  var a = document.createElement('a');
  var img = document.createElement('img');
  var p = document.createElement('p');
  div.className = 'chat-bot';
  a.className = "message-bot";
  a.id = "cal-link"
  a.href = final;
  img.className = "calicon";
  p.className = "icondesc";
  p.innerHTML = "Zum Kalender <br> hinzufügen";
  a.appendChild(img);
  div.appendChild(a);
  div.appendChild(p);

  document.getElementsByClassName('chat-wrapper')[0].appendChild(div);
  addBreakDiv();

}

// PDF ausgeben
function addPDF(dlink){
  var div = document.createElement('div');
  var a = document.createElement('a');
  var img = document.createElement('img');
  var p = document.createElement('p');
  div.className = 'chat-bot';
  a.className = "message-bot";
  a.id = "pdf-link"
  a.href = dlink;
  a.target = "blank";
  img.className = "pdficon";
  p.className = "icondesc";
  p.innerHTML = "PDF öffnen";
  a.appendChild(img);
  div.appendChild(a);
  div.appendChild(p);
  document.getElementsByClassName('chat-wrapper')[0].appendChild(div);
  addBreakDiv();
}

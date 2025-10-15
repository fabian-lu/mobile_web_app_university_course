@extends('default')

@section('title')
Chat
@endsection

@section('content')

<div class="wrapper2 d-flex">
  <div class="sideMenu2">

      <div class="note-bar bg-darkblue helpbar">
        <p class="note-bar-header">Was du Anna fragen kannst
        </p>
      </div>


      <p class="helptext">1. Begrüße Anna</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Hallo! </p>
      </div>

      <p class="helptext">2. Frage nach der Email eines Dozierenden</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Wie ist die Email von Silbersdorff? </p>
      </div>


      <p class="helptext">3. Frage nach der Telefonnummer eines Dozierenden</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext">Wie ist die Telefonnummer von Brosenne?</p>
      </div>

      <p class="helptext">4. Frage, welches Modul welcher Dozierende leitet</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> “Welche Module macht Brosenne?” </p>
      </div>

      <p class="helptext">5. Frage, wo sich ein bestimmtes Gebäude befindet</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext">Wo ist das ZHG?</p>
      </div>

      <p class="helptext">6. Frage, wann welche Mensa geöffnet hat</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext">Wie sind die Öffnungszeiten der Mensa am Nordcampus?</p>
      </div>

      <p class="helptext">7. Frage nach der aktuellsten Aufzeichnung eines deiner Module</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Gibt es zu Mathe eine neue Aufzeichnung? </p>
      </div>

      <p class="helptext">8. Frage, wieviele Credits ein Modul bringt</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Wieviele Credits gibt Jahresabschluss </p>
      </div>


      <p class="helptext">9. Frage nach dem aktuellsten Dokument eines Moduls</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Was ist das neuste Dokument in Mathe? </p>
      </div>

      <p class="helptext">10. Frage, wo eine Vorlesung stattfindet</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Wo findet Statistik statt? </p>
      </div>

      <p class="helptext">11. Frage, wann eine Veranstaltung stattfindet</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Wann findet Informatik II statt? </p>
      </div>

      <p class="helptext">12. Melde dich für eine Prüfung an</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Melde mich für die Jahresabschluss Klausur an. </p>
      </div>

      <p class="helptext">13. Melde dich von einer Prüfung ab</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Jahresabschluss Klausur abmelden. </p>
      </div>

      <p class="helptext">14. Frage nach der Anmeldefrist einer Prüfung</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Wann ist die Anmeldefrist für die Mathe Klausur?. </p>
      </div>

      <p class="helptext">15. Frage, wann eine Klausur stattfindet</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Wann findet die IKS Prüfung statt. </p>
      </div>

      <p class="helptext">16. Frage, wo eine Klausur stattfindet</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Wo findet die IKS Prüfung statt. </p>
      </div>

      <p class="helptext">17. Frage nach einem Ansprechpartner</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Wer ist mein Ansprechpartner für BWL? </p>
      </div>

      <p class="helptext">18. Frage nach dem Modulkatalog</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Zeig mir den Modulkatalog für Wirtschaftsinformatik. </p>
      </div>

      <p class="helptext">19. Frage nach der Prüfungsordnung</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Zeig mir die Prüfungsordnung für BWL. </p>
      </div>

      <p class="helptext">20. Frage, was Anna kann</p>
      <div class="breakdiv"></div>
      <div class="helpbubble">
        <p class="helpbubbletext"> Was kannst du? </p>
      </div>




  </div>
</div>


<div class="wrapper d-flex">
  <div class="sideMenu bg-mattBlue">
    <div class="sidebar">


      <div class="note-bar bg-red">
        <p class="note-bar-header">Bevorstehende Veranstaltungen
          <img src="images/calendar-day.svg" class="filter-white bar-icon">
        </p>
      </div>
      <div class="note-content-box">
        <div class="ev">
          <ul class="events">
            <li>
              <time id="etime1"></time>
              <span id="esub1"></span>
            </li>
            <li>
              <time id="etime2"></time>
              <span id="esub2"></span>
            </li>
            <li>
              <time id="etime3"></time>
              <span id="esub3"><</span>
            </li>

          </ul>
        </div>
      </div>

      <div class="note-bar bg-green">
        <p class="note-bar-header">Bevorstehende Prüfungen
          <img src="images/pen.svg" class="filter-white bar-icon">
        </p>

      </div>
      <div class="note-content-box">
        <div class="ev">
          <ul class="events">
            <li>
              <time id="extime1"></time>
              <span id="exsub1"></span>
            </li>
            <li>
              <time id="extime2"></time>
              <span id="exsub2"></span>
            </li>

          </ul>
        </div>
      </div>

      <div class="note-bar bg-darkred">
        <p class="note-bar-header">Uni-News
          <img src="images/bullhorn.svg" class="filter-white bar-icon">
        </p>

      </div>
      <div class="note-content-box">
        <p class="feed-item-title"></p>
        <script src="//rss.bloople.net/?url=https%3A%2F%2Fwww.uni-goettingen.de%2Frss%2Fpressemitteilungen.rss&detail=10&limit=3&showtitle=false&type=js"></script>
        <a target="_blank" class="feed-item-link" id="feedlink" href="https://www.uni-goettingen.de/de/presseinformationen/3240.html">Weitere News...</a>
        <div style="height:15px;"></div>
      </div>

      <div class="note-bar bg-orange">
        <p class="note-bar-header">Corona-News
          <img src="images/shield-virus.svg" class="filter-white bar-icon">
        </p>
      </div>
      <div class="note-content-box">
        <p class="feed-item-title"></p>
        <script src="//rss.bloople.net/?url=https%3A%2F%2Fwww.rki.de%2FSiteGlobals%2FFunctions%2FRSSFeed%2FRSSGenerator_nCoV.xml&detail=12&limit=3&showtitle=false&type=js"></script>
      </div>


    </div>
  </div>

@endsection

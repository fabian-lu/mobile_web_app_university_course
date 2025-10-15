<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Veranstaltung;
use App\Dozent;
use App\Mensa;
use App\Nachrichten;
use App\Studiengang;
use App\Modul;
use App\Raum;
use App\Gebaeude;
use App\Pruefung;
use App\Aufzeichnung;
use App\Buchung;
use App\Dokument;
use App\Http\Controllers\Cache;

use Google\Cloud\Dialogflow\V2\EntityType;
use Google\Cloud\Dialogflow\V2\IntentsClient;
use Google\Cloud\Dialogflow\V2\SessionsClient;
use Google\Cloud\Dialogflow\V2\TextInput;
use Google\Cloud\Dialogflow\V2\QueryInput;
use Google\Cloud\Dialogflow\V2\EntityTypesClient;
use Google\Cloud\Dialogflow\V2\QueryResult;
use PhpParser\Node\Expr\FuncCall;
use Illuminate\Support\Facades\DB;
use Exception;
use PhpParser\Node\Stmt\TryCatch;

require __DIR__.'/vendor/autoload.php';

// Map
$GLOBALS ['isMap'] = False;

$GLOBALS ['lat']    = '';
$GLOBALS ['lon'] = '';

//Kalender
$GLOBALS ['isCal'] = False;

$GLOBALS ['startdate'] = '';
$GLOBALS ['starttime'] = '';
$GLOBALS ['enddate'] = '';
$GLOBALS ['endtime'] = '';
$GLOBALS ['title'] = '';
$GLOBALS ['location'] = '';

//Document
$GLOBALS ['isDoc'] = False;
$GLOBALS ['dlink'] = '';

//Video
$GLOBALS ['isVideo'] = False;
$GLOBALS ['vlink'] = '';

//Context
//$GLOBALS ['lastModul'] = '';




class NewController extends Controller
{

    public function wetter(Request $request) {
        $apiKey = "33f70eaed763e47eef27ebe409241be8";
        $cityId = "2918632";
        $googleApiUrl = "https://api.openweathermap.org/data/2.5/onecall?lat=51.533329&lon=9.93333&units=metric&exclude=minutely,daily&appid=33f70eaed763e47eef27ebe409241be8";





        $ch = curl_init();

        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_URL, $googleApiUrl);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_VERBOSE, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);

        curl_close($ch);
        $data = json_decode($response);
        $currentTime = time();


        $temperature = $data->current->temp;
        $feelsLike = $data->current->feels_like;
        $InfoString = "Die aktuelle Temperatur beträgt " . $temperature . "°C und fühlt sich wie " . $feelsLike . "°C an.";
        //print($InfoString);
        return response()->json([
          'weather'=>$InfoString
        ]);

      }

  public function chat() {
    return view('pages.chat');
  }

  public function login() {
    return view('pages.login');
  }


  public function veranstaltungen() {
    return view('pages.veranstaltungen');
  }


  public function karte() {
    return view('pages.karte');
  }

  public function onLoad(Request $request){


    // Datenbankabfrage für Module und Prüfungen
    $veranstaltungen = Modul::select('Name', 'Uhrzeit', 'Wochentag')->get()->toJson(JSON_PRETTY_PRINT);
    $pruefungen = Pruefung::join('moduls', 'pruefungs.modul_id', '=', 'moduls.ModulID')->select('moduls.Name', 'pruefungs.Datum', 'pruefungs.Uhrzeit', 'pruefungs.Angemeldet')->orderBy('pruefungs.Datum', 'asc')->get()->toJson();

    // Prüfungs- JSON in Array umwandeln
    $examArray = json_decode($pruefungen, true);

    // Heutiges Datum für Vergleich
    $today = strtotime(date('Y-m-d'));

    // Arrays für die Speicherung der einzelnen Attribute der Prüfungen
    $examname = [];
    $examdate = [];
    $examtime = [];
    $examreg = [];


    // Array durchlafuen und die Prüfungen speichern, die noch anstehen
    $k = 0;

    for($i = 0; $i < count($examArray)-1; $i++){
      if($today <= strtotime($examArray[$i]["Datum"])){
        $examname[$k] = $examArray[$i]["Name"];
        if($examArray[$i]["Name"] == "Informations- und Kommunikationssysteme") $examname[$k] = "IKS";
        if($examArray[$i]["Name"] == "Einführung in die Finanzwirtschaft") $examname[$k] = "FIWI";
        $examdate[$k] = date("d.m.y", strtotime($examArray[$i]["Datum"]));
        $examtime[$k] = $examArray[$i]["Uhrzeit"];
        $examreg[$k] = $examArray[$i]['Angemeldet'];
        $k++;
      }
    }

    // Veranstaltungs- JSON in Array umwandeln
    $lectureArray = json_decode($veranstaltungen, true);

    // Arrays für die Speicherung der einzelnen Attribute der Prüfungen
    $nameArray = [];
    $dayArray = [];
    $timeArray = [];

    // Aktueller Wochentag und Uhrzeit
    date_default_timezone_set('CET');
    $date = date('w')-1;
    $time = date('H:i');

    $wochentage = ["Montag", "Dienstag", "Mittwoch", "Donnerstag", "Freitag", "Samstag", "Sonntag"];

    // Wenn wochenende, gehe von Montag aus
    if($date > 4) $date = 0;
    $tag = $wochentage[$date];

    // Veranstaltuns- Array durchlaufen, und die heutigen ($tag) Veranstaltungen speichern, wo "Uhrzeit" > aktuelle Uhrzeit
    $j = 0;
    $todaycount = 0;
    for($i = 0; $i < count($lectureArray)-1; $i++){
      if($lectureArray[$i]["Wochentag"] == $tag){
        if($time < substr($lectureArray[$i]["Uhrzeit"], 0, -6)){
            $nameArray[$j] = $lectureArray[$i]["Name"];
            if($lectureArray[$i]["Name"] == "Informations- und Kommunikationssysteme") $nameArray[$j] = "IKS";
            if($lectureArray[$i]["Name"] == "Einführung in die Finanzwirtschaft") $nameArray[$j] = "FIWI";
            $dayArray[$j] = "Heute";
            $timeArray[$j] = substr($lectureArray[$i]["Uhrzeit"], 0, -6);
            $j++;
            $todaycount++;
        }
      }

    }

    // So lange keine 5 Veranstaltungen gespeichert sind, Array weiter durchlaufen und jeweils $tag erhöhen
    while(count($nameArray) < 5){
      $date++;
      if($date > 4) {
        $date = 0;
      }
      $tag = $wochentage[$date];
      for($i = 0; $i < count($lectureArray)-1; $i++){
        if($lectureArray[$i]["Wochentag"] == $tag){
          //$eday1 = $someArray[$i]["Name"];
          $nameArray[$j] = $lectureArray[$i]["Name"];
          if($lectureArray[$i]["Name"] == "Informations- und Kommunikationssysteme") $nameArray[$j] = "IKS";
          if($lectureArray[$i]["Name"] == "Einführung in die Finanzwirtschaft") $nameArray[$j] = "FIWI";
          $dayArray[$j] = $lectureArray[$i]["Wochentag"];
          $timeArray[$j] = substr($lectureArray[$i]["Uhrzeit"], 0, -6);
          $j++;
        }
      }
    }

    // Veranstaltungen, die am selben Tag sind nach Uhrzeit sortieren
    $swapped = 1;
    while($swapped == 1){
      $swapped = 0;
      for($i = 0; $i < 4; $i++){
        if($dayArray[$i] == $dayArray[$i+1] && $timeArray[$i] > $timeArray[$i+1]){
            $tmpName = $nameArray[$i];
            $tmpDate = $dayArray[$i];
            $tmpTime = $timeArray[$i];

            $nameArray[$i] = $nameArray[$i+1];
            $dateArray[$i] = $dayArray[$i+1];
            $timeArray[$i] = $timeArray[$i+1];

            $nameArray[$i+1] = $tmpName;
            $dayArray[$i+1] = $tmpDate;
            $timeArray[$i+1] = $tmpTime;

            $swapped = 1;
          }
      }
    }

    // Ausgabe-Strings erzeugen, abhängig von der Anzahl an heutigen Veranstaltungen
    if($todaycount == 0){
      $todaystring = "Du hast heute keine weiteren Veranstaltungen.";
      $upcomingString = "Deine nächsten Veranstaltungen sind " . $nameArray[0] . " am " . $dayArray[0] . " um " . $timeArray[0] . " Uhr, " . $nameArray[1] . " am " . $dayArray[1] . " um " . $timeArray[1] . " Uhr und " . $nameArray[2] . " am " . $dayArray[2] . " um " . $timeArray[2] . " Uhr.";
    }
    else if($todaycount == 1){
      $todaystring = "Du hast heute noch eine Veranstaltungen. " . $nameArray[0] . " um " . $timeArray[0] . " Uhr.";
      $upcomingString = "";
    }
    else if ($todaycount == 2) {
      $todaystring = "Du hast heute noch zwei Veranstaltungen. " . $nameArray[0] . " um " . $timeArray[0] . " Uhr und " . $nameArray[1] . " um " . $timeArray[1] . " Uhr.";
      $upcomingString = "";
    }
    else if ($todaycount == 3) {
      $todaystring = "Du hast heute noch drei Veranstaltungen. " . $nameArray[0] . " um " . $timeArray[0] . " Uhr, " . $nameArray[1] . " um " . $timeArray[1] . " Uhr und "  . $nameArray[2] . " um " . $timeArray[2] . " Uhr.";
      $upcomingString = "";
    }
    else if ($todaycount > 3) {
      $todaystring = "Deine nächsten drei Veranstaltungen sind " + $nameArray[0] . " um " . $timeArray[0] . " Uhr, " . $nameArray[1] . " um " . $timeArray[1] . " Uhr und "  . $nameArray[2] . " um " . $timeArray[2] . " Uhr.";
      $upcomingString = "";
    }

    // Daten als JSON an Frontend zurückgeben
    return response()->json([

      'eday1'=>$dayArray[0],
      'etime1'=>$timeArray[0],
      'esub1'=>$nameArray[0],

      'eday2'=>$dayArray[1],
      'etime2'=>$timeArray[1],
      'esub2'=>$nameArray[1],

      'eday3'=>$dayArray[2],
      'etime3'=>$timeArray[2],
      'esub3'=>$nameArray[2],

      'todaycount'=>$todaycount,

      'todayString'=>$todaystring,
      'upcomingString'=>$upcomingString,

      'exdate1'=>$examdate[0],
      'extime1'=>$examtime[0],
      'exname1'=>$examname[0],
      'exreg1' =>$examreg[0],
      'exdate2'=>$examdate[1],
      'extime2'=>$examtime[1],
      'exname2'=>$examname[1],
      'exreg2' =>$examreg[1]

    ]);

  }

  // Funktion verarbeitet den Textinput des Nutzers

  public function chatInput(Request $request) {

    $text = $request->message;


    // Variablen für Dialogflow

    $projectId = 'projektseminartest-necehf';
    $sessionId = '123456';
    $languageCode = 'de';

    // Neue Session erstellen

    $test = array('credentials' => __DIR__ . '/client-secret.json');
    $sessionsClient = new SessionsClient($test);
    $session = $sessionsClient->sessionName($projectId, $sessionId ?: uniqid());


    // Text verarbeiten, falls eingegeben

    if($text !== '') {


      $textInput = new TextInput();
      $textInput->setText($text);
      $textInput->setLanguageCode($languageCode);

      // create query input / Query erzeugen
      $queryInput = new QueryInput();
      $queryInput->setText($textInput);

      // get response and relevant info  / Antwort von Dialogflow erhalten
      $response = $sessionsClient->detectIntent($session, $queryInput);
      $queryResult = $response->getQueryResult();
      $queryText = $queryResult->getQueryText();
      $intent = $queryResult->getIntent();
      $displayName = $intent->getDisplayName();
      $confidence = $queryResult->getIntentDetectionConfidence();

      // Array mit Key-Paaren und entsprechenden Werten

      $parameter=(array)(json_decode($queryResult->getParameters()->serializeToJsonString()));


      // IntentSwitch mit Funktionsaufruf und Parameterübergabe:

    Try{
        $fulfilmentText = NewController::IntentSwitch($displayName, $parameter);  // . ' Confidence: ' . $confidence; / Aktivieren, falls Confidence ausgegeben werden soll
    }  catch (Exception $e){
        $fulfilmentText = $e->getMessage();
    }

    }


    // Unterscheidung in 5 Response-Arten: Map, Kalender, Dokument, Video oder Normal

    // Ausgabe der entsprechenden Antwort

    If($GLOBALS['isMap'] == True){
        return response()->json(['message'=>$text, 'fulfilment'=>$fulfilmentText, 'lat'=>$GLOBALS['lat'], 'lon'=>$GLOBALS['lon']]);
    }
    If($GLOBALS['isCal'] == True){
        return response()->json(['message'=>$text, 'fulfilment'=>$fulfilmentText, 'startdate'=>$GLOBALS['startdate'], 'starttime'=>$GLOBALS['starttime'], 'enddate'=>$GLOBALS['enddate'], 'endtime'=>$GLOBALS['endtime'], 'title'=>$GLOBALS['title'], 'location'=>$GLOBALS['location']]);
    }
    If($GLOBALS['isDoc'] == True){
        return response()->json(['message'=>$text, 'fulfilment'=>$fulfilmentText, 'dlink'=>$GLOBALS['dlink']]);
    }
    If($GLOBALS['isVideo'] == True){
        return response()->json(['message'=>$text, 'fulfilment'=>$fulfilmentText, 'vlink'=>$GLOBALS['vlink']]);
    }
    else{
        return response()->json(['message'=>$text, 'fulfilment'=>$fulfilmentText]);
    }


    // Abschließend Sitzung beenden

    $sessionsClient->close();

    // Funktion setzt alle globalen Antwortvariablen zurück, sodass sie neu beschrieben werden können

    NewController::ClearGlobalVars();


  }

  public function ClearGlobalVars(){

    // Map

    $GLOBALS ['isMap'] = False;

    $GLOBALS ['lat']    = '';
    $GLOBALS ['lon'] = '';

    // Kalender

    $GLOBALS ['isCal'] = False;

    $GLOBALS ['startdate'] = '';
    $GLOBALS ['starttime'] = '';
    $GLOBALS ['enddate'] = '';
    $GLOBALS ['endtime'] = '';
    $GLOBALS ['title'] = '';
    $GLOBALS ['location'] = '';

    // Document

    $GLOBALS ['isDoc'] = False;
    $GLOBALS ['dlink'] = '';

    // Video

    $GLOBALS ['isVideo'] = False;
    $GLOBALS ['vlink'] = '';
  }


  // IntentSwitch ist der Controller für die Antworten
  // Für jeden Intent wird die spezifische Funktion aufgerufen

  public function IntentSwitch($displayName, $parameter) {

        switch($displayName) {

                case '':
                    return 'Das habe ich leider nicht verstanden. Vielleicht könntest du es anders Formulieren?';


                case 'DFI':
                $rn = rand(1,3);
                switch($rn){
                    case 1:
                        return 'Sorry, das hab ich leider nicht verstanden &#129300; . Gib mir doch noch ein paar Zusatzinfos.';
                    case 2:
                        return 'Kannst du das nochmal anders formulieren &#128517; ?';
                    case 3:
                        return  'Diese Anfrage hab ich nicht ganz verstanden. Bitte schreib mir das nochmal anders &#128578; .';
                }

                case 'Welcome':
                $rn = rand(1,3);
                switch($rn){
                    case 1:
                        return 'Na, alles klar &#128521; ?';
                    case 2:
                        return 'Alles fit &#128521; ?';
                    case 3:
                        return	'Hallo &#128521; ?';
                }

                case 'Help':
                $rn = rand(1,2);
                switch($rn){
                  case 1:
                    return 'Du kannst mich zum Beispiel fragen, wann eine deiner Veranstaltungen normalerweise stattfindet,
                    oder wo sich das LSG befindet &#128373; . Für weitere Infos tippe auf das Fragezeichen oben rechts.';
                  case 2:
                    return 'Ich bin deine digitale Assistentin und kann dir schnell Infos zu deinem Studienalltag besorgen &#129299; . Was ich alles kann findest du, wenn du oben rechts auf das Fragezeichen tippst.';
                }

                case 'DozentEmail':
                    return NewController::DozentEmail($parameter);
                break;

                case 'DozentTelefonnummer':
                    return NewController::DozentTelefonnummer($parameter);
                break;

                case 'DozentModul':
                    return NewController::DozentModul($parameter);
                break;

                case 'GebaeudeOrt':
                    return NewController::GebaeudeOrt($parameter);
                break;

                case 'MensaOeffnungszeiten':
                    return NewController::MensaOeffnungszeiten($parameter);
                break;

                case 'ModulAufzeichnung':
                    return NewController::ModulAufzeichnung($parameter);
                break;

                case 'ModulCredits':
                    return NewController::ModulCredits($parameter);
                break;

                case 'ModulDokument':
                    return NewController::ModulDokument($parameter);
                break;

                case 'ModulDozent':
                    return NewController::ModulDozent($parameter);
                break;

                case 'ModulOrt':
                    return NewController::ModulOrt($parameter);
                break;

                case 'ModulPruefungAbmelden':
                    return NewController::ModulPruefungAbmelden($parameter);
                break;

                case 'ModulPruefungAnmelden':
                    return NewController::ModulPruefungAnmelden($parameter);
                break;

                case 'ModulPruefungAbmeldenFrist':
                    return NewController::ModulPruefungAbmeldenFrist($parameter);
                break;

                case 'ModulPruefungAnmeldenFrist':
                    return NewController::ModulPruefungAnmeldenFrist($parameter);
                break;

                case 'ModulPruefungOrt':
                    return NewController::ModulPruefungOrt($parameter);
                break;

                case 'ModulPruefungZeit':
                    return NewController::ModulPruefungZeit($parameter);
                break;

                case 'ModulUhrzeitWochentag':
                    return NewController::ModulUhrzeitWochentag($parameter);
                break;

                case 'NaechsteBuchungZeit':
                    return NewController::NaechsteBuchungZeit($parameter);
                break;

                case 'NewsStudiengangFeed':
                    return NewController::NewsStudiengangFeed($parameter);
                break;

                case 'StudiengangAnsprechpartner':
                    return NewController::StudiengangAnsprechpartner($parameter);
                break;

                case 'StudiengangModulkatalog':
                    return NewController::StudiengangModulkatalog($parameter);
                break;

                case 'StudiengangPruefungsordnung':
                    return NewController::StudiengangPruefungsordnung($parameter);
                break;

        }
  }

  // IntentFunktionen

    function DozentEmail($parameter) {

        // Funktion sucht die Email eines Dozenten in der Datenbank und gibt diese aus

        Try{
            $dataArray = Dozent::where('DozentID', $parameter['Dozent'])->get()->toArray();
            $dozent = $dataArray[0]['Name'];
            $email = $dataArray[0]['Email'];

            $ausgabe = "Die Email Adresse von " .  $dozent . " lautet: " . $email . ". Kann ich Dir sonst noch helfen?";

            return $ausgabe;

        } catch (Exception $e){
            $ausgabe = $e->getMessage() . "";

            return $ausgabe;
        }

    }

    function DozentTelefonnummer($parameter) {

        // Funktion sucht die Telefonnummer eines Dozenten in der Datenbank und gibt diese aus

        Try{
            $dataArray = Dozent::where('DozentID', $parameter['dozent'])->get()->toArray();
            $dozent = $dataArray[0]['Name'];
            $telefonNummer = $dataArray[0]['Telefonnummer'];
            $ausgabe = $dozent . " Telefonnummer ist " . $telefonNummer . ". ";

            return $ausgabe;

        } catch (Exception $e){
            $ausgabe = $e->getMessage() . "";

            return $ausgabe;
        }

    }

    function DozentModul($parameter) {

        // Funktion sucht mithilfe des Names des Dozenten alle anderen Module von diesem raus

        Try{
            $dataArray = Dozent::join('moduls', 'moduls.dozent_id', '=', 'dozents.DozentID')->where('dozents.DozentID', $parameter['dozent'])->select('moduls.Name')->get()->toArray();
            $dozent = Dozent::where('DozentID', $parameter['dozent'])->value('Name');
            $module = "";

            foreach($dataArray as $key => $modul) {
            if($key === array_key_last($dataArray)) {
                $module = $module . $modul['Name'] . ".";
            } else {
                $module.= $modul['Name'] . ", ";
            }

            }

            $ausgabe = "Weitere Module von " . $dozent  . " sind: " . $module;

            return $ausgabe;

        } catch (Exception $e){
            $ausgabe = $e->getMessage();

            return $ausgabe;
        }



    }

    function GebaeudeOrt($parameter) {

        // Funktion sucht die Wegbeschreibung zu einem Gebäude raus inklusive der Längen- und Breitenkarte, um die Position in der Map anzuzeigen

        Try{
            $GWegbeschreibung = Gebaeude::where('GebaeudeName', $parameter['Gebaeude'])->value('Lagebeschreibung');

            $GLOBALS['isMap'] = True;
            $GLOBALS['lat'] = Gebaeude::where('GebaeudeName', $parameter['Gebaeude'])->value('Laengengrad');
            $GLOBALS['lon'] = Gebaeude::where('GebaeudeName', $parameter['Gebaeude'])->value('Breitengrad');

            return $GWegbeschreibung;

        } catch(Exception $e){
            return $e->getMessage();
        }

    }

    function MensaOeffnungszeiten($parameter) {

        // Funktion sucht die Öffnungszeiten der Mensa raus

        Try{
            $mensa = $parameter['MensaGebaeude'];
            $uhrzeit = Mensa::where('MensaName', $mensa)->value('Oeffnungszeit');
            $ausgabe = "Die " . $mensa .  " Öffnungszeiten sind im Moment von " . $uhrzeit . ". Bitte wasch dir gründlich die Hände und achte auf einen Mindesabstand von 1,5 m zu anderen Personen :)";

            return $ausgabe;

        } catch(Exception $e){
            return $e->getMessage();
        }

    }

    function ModulAufzeichnung($parameter) {

        // Funktion sucht die letzte Aufzeichung eines Moduls raus, als Video ausgeben

        // Wenn kein Modul übergeben wird, prüfen, ob bereits nach einem gefragt wurde und dieses verwenden

        if($parameter['modul']==''){
            Try{
                $modul = $modul = session('ContextModul');
                $datum = Aufzeichnung::join('moduls', 'moduls.ModulID', '=', 'aufzeichnungs.AufzeichnungID')->where('moduls.Name', $modul)->select('aufzeichnungs.Uploaddatum')->orderBy('aufzeichnungs.Uploaddatum', 'desc')->first()->toArray();
                $link = Aufzeichnung::where('Uploaddatum', $datum)->value('Link');

                $GLOBALS['isVideo'] = True;
                $GLOBALS['vlink'] = $link;

                return "Falls du immernoch " . $modul . " meinst, die aktuellste Aufzeichnung von " . $modul .  " ist vom " . $datum['Uploaddatum'];
                } catch(Exception$e){
                    return $e->getMessage();
                }
        }
        else{
            Try{
                $modul = $parameter['modul'];
                $datum = Aufzeichnung::join('moduls', 'moduls.ModulID', '=', 'aufzeichnungs.AufzeichnungID')->where('moduls.Name', $modul)->select('aufzeichnungs.Uploaddatum')->orderBy('aufzeichnungs.Uploaddatum', 'desc')->first()->toArray();
                $link = Aufzeichnung::where('Uploaddatum', $datum)->value('Link');

                $GLOBALS['isVideo'] = True;
                $GLOBALS['vlink'] = $link;

                session(['ContextModul' => $parameter['modul']]);

                return "Die aktuellste Aufzeichnung von " . $modul .  " ist vom " . $datum['Uploaddatum'];

                } catch(Exception$e){
                    return $e->getMessage();
            }
        }

    }

    function ModulCredits($parameter) {

        // Funktion gibt die Anzahl der Credits eines Moduls zurück

        If($parameter['modul']==''){
            Try{
                $modul = session('ContextModul');
                $cp =  Modul::where('Name', $modul)->value('CT');

                return "Falls du immernoch " . $modul . " meinst, " . $modul .  " bringt dir " . $cp  . " Creditpunkte.";
            } catch (Exception $e){
                $ausgabe = $e->getMessage();

                return $ausgabe;
            }
        }
        else{
            Try{
                $modul = $parameter['modul'];
                $cp =  Modul::where('Name', $modul)->value('CT');

                session(['ContextModul' => $parameter['modul']]);

                return "Das Modul " . $modul .  " bringt dir " . $cp  . " Creditpunkte.";
            } catch (Exception $e){
                $ausgabe = $e->getMessage();

                return $ausgabe;
            }
        }

    }

    function ModulDokument($parameter) {

        // Funktion gibt das neuste Dokument eines Moduls zurück

        if($parameter['modul']==''){
            Try{
                $modul = session('ContextModul');
                $modulID = Modul::where('Name', $parameter['modul'])->value('ModulID');
                $link = Dokument::where('modul_id', $modulID)->select('Link')->orderBy('UploadDatum', 'desc')->first();

                $GLOBALS['isDoc'] = true;
                $GLOBALS['dlink'] = $link->Link;

                return 'Falls du du immernoch ' . $modul .  ' meinst, das neuste Dokument von ' . $modul . ' findest du hier:';
            }catch(Exception $e){
                return $e->getMessage();
            }
        }
        else{
            Try{
                $modul = $parameter['modul'];
                $modulID = Modul::where('Name', $parameter['modul'])->value('ModulID');
                $link = Dokument::where('modul_id', $modulID)->select('Link')->orderBy('UploadDatum', 'desc')->first();
                session(['ContextModul' => $parameter['modul']]);

                $GLOBALS['isDoc'] = true;
                $GLOBALS['dlink'] = $link->Link;

                return 'Das neuste Dokument von ' . $modul . ' findest du hier:';
            }catch(Exception $e){
                return $e->getMessage();
            }
        }

    }

    function ModulDozent($parameter) {

        // Funktion sucht den Dozent eines bestimmten Moduls

        If($parameter['modul']==''){
            Try{
                $modul = session('ContextModul');
                $dozentArray = Dozent::join('moduls', 'moduls.dozent_id', '=', 'dozents.DozentID')->where('moduls.Name', $parameter['modul'])->select('dozents.Name')->get()->toArray();
                $dozent = $dozentArray[0]['Name'];

                session(['ContextModul' => $parameter['modul']]);

                return $dozent . " leitet die Veranstaltung " . $modul . ".";
            }catch(Exception $e){
                return $e->getMessage();
            }
        }else{
            Try{
                $modul = $parameter['modul'];
                $dozentArray = Dozent::join('moduls', 'moduls.dozent_id', '=', 'dozents.DozentID')->where('moduls.Name', $parameter['modul'])->select('dozents.Name')->get()->toArray();
                $dozent = $dozentArray[0]['Name'];

                session(['ContextModul' => $parameter['modul']]);

                return $dozent . " leitet die Veranstaltung " . $modul . ".";
            }catch(Exception $e){
                return $e->getMessage();
            }
        }


    }

    function ModulOrt($parameter) {

        // Funktion sucht den Raum einer Veranstaltung

        If($parameter['modul']==''){
            Try{
                $ModulName = Modul::where('Name', session('ContextModul'))->value('Name');
                $RaumID = Modul::where('Name', session('ContextModul'))->value('raum_id');


                return 'Normalerweise findet ' . $ModulName . ' in ' . $RaumID . ' statt. Jedoch finden aufgrund der aktuellen Situation die Vorlesungen online statt oder sind als Aufzeichnungen vorhanden &#128105; .';
            } catch(Exception $e){
                return $e->getMessage();
            }
        }else{
            Try{
                $ModulName = Modul::where('Name', $parameter['modul'])->value('Name');
                $RaumID = Modul::where('Name', $parameter['modul'])->value('raum_id');

                session(['ContextModul' => $parameter['modul']]);

                return 'Normalerweise findet ' . $ModulName . ' in ' . $RaumID . ' statt. Jedoch finden aufgrund der aktuellen Situation die Vorlesungen online statt oder sind als Aufzeichnungen vorhanden &#128105; .';
            } catch(Exception $e){
                return $e->getMessage();
            }
        }
    }

    function ModulPruefungAbmelden($parameter) {

        // Funktion meldet von einer Klausur ab

        If($parameter['modul']==''){
            Try{
                $modulName = session('ContextModul');

                $modulID = Modul::where('Name', $modulName)->value('ModulID');
                Pruefung::where('modul_id', $modulID)->update(['Angemeldet' => 0]);

                return 'Du hast dich für die ' . $modulName . ' Klausur abgemeldet.';

                }catch(Exception $e){
                    return $e->getMessage();
                }
        }else{
            Try{
                $modulName = $parameter['modul'];
                $modulID = Modul::where('Name', $modulName)->value('ModulID');
                Pruefung::where('modul_id', $modulID)->update(['Angemeldet' => 0]);

                session(['ContextModul' => $parameter['modul']]);

                return 'Du hast dich für die ' . $modulName . ' Klausur abgemeldet.';

            } catch(Exception $e){
                return $e->getMessage();
            }
        }

    }


    function ModulPruefungAnmelden($parameter) {

        // Funktion meldet zu einer Klausur an

            If($parameter['modul']==''){
                Try{
                    $modulName = session('ContextModul');
                    //$modulID = Modul::where('Name', $modulName)->select('ModulID')->get()->toArray();
                    $modulID = Modul::where('Name', $modulName)->value('ModulID');
                    Pruefung::where('modul_id', $modulID/*[0]['ModulID']*/)->update(['Angemeldet' => 1]);

                    return 'Du hast dich für die ' . $modulName . ' Klausur angemeldet.';

                }catch(Exception $e){
                    return $e->getMessage();
                }

            }else{
                Try{
                    $modulName = $parameter['modul'];
                    //$modulID = Modul::where('Name', $modulName)->select('ModulID')->get()->toArray();
                    $modulID = Modul::where('Name', $modulName)->value('ModulID');
                    Pruefung::where('modul_id', $modulID/*[0]['ModulID']*/)->update(['Angemeldet' => 1]);

                    session(['ContextModul' => $parameter['modul']]);

                    return 'Du hast dich für die ' . $modulName . ' Klausur angemeldet.';

                }catch(Exception $e){
                    return $e->getMessage();
                }
            }

    }

    function ModulPruefungAbmeldenFrist($parameter){

        // Funktion sucht die Abmeldefrist für eine Prüfung

        If($parameter['modul']==''){
            $modulName = session('ContextModul');
            $abmeldeFristArray = Pruefung::join('moduls', 'moduls.pruefung_id', '=', 'pruefungs.PruefungID')->where('moduls.Name', $modulName)->select('pruefungs.Abmeldefrist_bis')->get()->toArray();
            $abmeldeFrist = $abmeldeFristArray[0]['Abmeldefrist_bis'];


            return "Wenn du dich lieber von der Klausur abmelden möchtest, dann kannst du das noch bis zum " . $abmeldeFrist . " machen &#129299;";
        }else{
            $modulName = $parameter['modul'];
            $abmeldeFristArray = Pruefung::join('moduls', 'moduls.pruefung_id', '=', 'pruefungs.PruefungID')->where('moduls.Name', $modulName)->select('pruefungs.Abmeldefrist_bis')->get()->toArray();
            $abmeldeFrist = $abmeldeFristArray[0]['Abmeldefrist_bis'];

            session(['ContextModul' => $parameter['modul']]);

            return "Wenn du dich lieber von der Klausur abmelden möchtest, dann kannst du das noch bis zum " . $abmeldeFrist . " machen &#129299;";

            }
    }

    function ModulPruefungAnmeldenFrist($parameter){

        // Funktion sucht die Anmeldefrist für die Prüfung

        If($parameter['modul']==''){
            $modulName = session('ContextModul');
            $anmeldeFristArray = Pruefung::join('moduls', 'moduls.pruefung_id', '=', 'pruefungs.PruefungID')->where('moduls.Name', $modulName)->select('pruefungs.Anmeldefrist_bis', 'pruefungs.Datum')->get()->toArray();
            $anmeldeFrist = $anmeldeFristArray[0]['Anmeldefrist_bis'];
            $pruefungstermin = $anmeldeFristArray[0]['Datum'];

            return "Um an der Prüfung zu " . $modulName . " am " . $pruefungstermin . " teilzunehmen, kannst du dich noch bis zum " .  $anmeldeFrist . " anmelden. Mach das am Besten früh genug, damit du es nicht vergisst &#128517;.";
        }else{
            $modulName = $parameter['modul'];
            $anmeldeFristArray = Pruefung::join('moduls', 'moduls.pruefung_id', '=', 'pruefungs.PruefungID')->where('moduls.Name', $modulName)->select('pruefungs.Anmeldefrist_bis', 'pruefungs.Datum')->get()->toArray();
            $anmeldeFrist = $anmeldeFristArray[0]['Anmeldefrist_bis'];
            $pruefungstermin = $anmeldeFristArray[0]['Datum'];

            session(['ContextModul' => $parameter['modul']]);

            return "Um an der Prüfung zu " . $modulName . " am " . $pruefungstermin . " teilzunehmen, kannst du dich noch bis zum " .  $anmeldeFrist . " anmelden. Mach das am Besten früh genug, damit du es nicht vergisst &#128517;.";
        }

    }

    function ModulPruefungOrt($parameter) {

        // Funktion gibt den Ort einer Prüfung und einen Kalendereintrag zurück

        If($parameter['modul']==''){
            Try{
                $ModulName = session('ContextModul');
                $ModulID = Modul::where('Name', $ModulName)->value('ModulID');
                $PDatum = Pruefung::where('modul_id', $ModulID)->value('Datum');
                $PUhrzeit = Pruefung::where('modul_id', $ModulID)->value('Uhrzeit');
                $PRaum = DB::select('SELECT pruefung_raum.raum_id
                                FROM moduls
                                JOIN pruefungs on pruefungs.PruefungID = moduls.pruefung_id
                                JOIN pruefung_raum on pruefungs.PruefungID = pruefung_raum.pruefung_id
                                WHERE moduls.Name = ?', [$ModulName]);
                $PRaum = (array) $PRaum[0];
                $PRaum = $PRaum['raum_id'];


                $GLOBALS ['isCal'] = True;

                $GLOBALS ['startdate'] = str_replace('-','',$PDatum);//'20201022';

                $startTimestrng = substr($PUhrzeit, 0, 5);
                $startTimestrng2 = str_replace(':','',$startTimestrng);
                $GLOBALS ['starttime'] = $startTimestrng2-200; //'1400';

                $GLOBALS ['enddate'] = str_replace('-','',$PDatum);//'20201022';

                $endTimestrng = substr($PUhrzeit, -5);
                $endTimestrng2 = str_replace(':','',$endTimestrng);
                $GLOBALS ['endtime'] = $endTimestrng2-200; //'1600';

                $GLOBALS ['title'] =  $ModulName;//'ModulName';
                $GLOBALS ['location'] = $PRaum;//'ZHG';


                return 'Die ' . $ModulName . ' Prüfung findet am ' . $PDatum . ' um ' . $PUhrzeit . ' im Raum ' . $PRaum . ' statt.';

            } catch(Exception $e){
                return $e->getMessage();
            }
        }else{

            Try{
                $ModulName = $parameter['modul'];
                $ModulID = Modul::where('Name', $ModulName)->value('ModulID');
                $PDatum = Pruefung::where('modul_id', $ModulID)->value('Datum');
                $PUhrzeit = Pruefung::where('modul_id', $ModulID)->value('Uhrzeit');
                $PRaum = DB::select('SELECT pruefung_raum.raum_id
                            FROM moduls
                            JOIN pruefungs on pruefungs.PruefungID = moduls.pruefung_id
                            JOIN pruefung_raum on pruefungs.PruefungID = pruefung_raum.pruefung_id
                            WHERE moduls.Name = ?', [$ModulName]);
                $PRaum = (array) $PRaum[0];
                $PRaum = $PRaum['raum_id'];

                session(['ContextModul' => $parameter['modul']]);


                $GLOBALS ['isCal'] = True;

                $GLOBALS ['startdate'] = str_replace('-','',$PDatum);//'20201022';

                $startTimestrng = substr($PUhrzeit, 0, 5);
                $startTimestrng2 = str_replace(':','',$startTimestrng);
                $GLOBALS ['starttime'] = $startTimestrng2-200; //'1400';

                $GLOBALS ['enddate'] = str_replace('-','',$PDatum);//'20201022';

                $endTimestrng = substr($PUhrzeit, -5);
                $endTimestrng2 = str_replace(':','',$endTimestrng);
                $GLOBALS ['endtime'] = $endTimestrng2-200; //'1600';

                $GLOBALS ['title'] =  $ModulName;//'ModulName';
                $GLOBALS ['location'] = $PRaum;//'ZHG';


                return 'Die ' . $ModulName . ' Prüfung findet am ' . $PDatum . ' um ' . $PUhrzeit . ' im Raum ' . $PRaum . ' statt.';

            } catch(Exception $e){
                return $e->getMessage();
            }
        }
    }

    function ModulPruefungZeit($parameter) {

        // Funktion gibt die Zeit einer Prüfung aus und den Kalendereintrag

        If($parameter['modul']==''){
            Try{
                $ModulName = session('ContextModul');
                $ModulID = Modul::where('Name', $ModulName)->value('ModulID');
                $PDatum = Pruefung::where('modul_id', $ModulID)->value('Datum');
                $PUhrzeit = Pruefung::where('modul_id', $ModulID)->value('Uhrzeit');
                $PRaum = DB::select('SELECT pruefung_raum.raum_id
                                FROM moduls
                                JOIN pruefungs on pruefungs.PruefungID = moduls.pruefung_id
                                JOIN pruefung_raum on pruefungs.PruefungID = pruefung_raum.pruefung_id
                                WHERE moduls.Name = ?', [$ModulName]);
                $PRaum = (array) $PRaum[0];
                $PRaum = $PRaum['raum_id'];



                $GLOBALS ['isCal'] = True;

                $GLOBALS ['startdate'] = str_replace('-','',$PDatum);//'20201022';

                $startTimestrng = substr($PUhrzeit, 0, 5);
                $startTimestrng2 = str_replace(':','',$startTimestrng);
                $GLOBALS ['starttime'] = $startTimestrng2-200; //'1400';

                $GLOBALS ['enddate'] = str_replace('-','',$PDatum);//'20201022';

                $endTimestrng = substr($PUhrzeit, -5);
                $endTimestrng2 = str_replace(':','',$endTimestrng);
                $GLOBALS ['endtime'] = $endTimestrng2-200; //'1600';

                $GLOBALS ['title'] =  $ModulName;//'ModulName';
                $GLOBALS ['location'] = $PRaum;//'ZHG';

                return 'Die ' . $ModulName . ' Prüfung findet am ' . $PDatum . ' um ' . $PUhrzeit . ' im Raum ' . $PRaum . ' statt.';
            } catch(Exception $e){
                return $e->getMessage();
            }
        }else{
            Try{
                $ModulName = $parameter['modul'];
                $ModulID = Modul::where('Name', $ModulName)->value('ModulID');
                $PDatum = Pruefung::where('modul_id', $ModulID)->value('Datum');
                $PUhrzeit = Pruefung::where('modul_id', $ModulID)->value('Uhrzeit');
                $PRaum = DB::select('SELECT pruefung_raum.raum_id
                            FROM moduls
                            JOIN pruefungs on pruefungs.PruefungID = moduls.pruefung_id
                            JOIN pruefung_raum on pruefungs.PruefungID = pruefung_raum.pruefung_id
                            WHERE moduls.Name = ?', [$ModulName]);
                $PRaum = (array) $PRaum[0];
                $PRaum = $PRaum['raum_id'];

                session(['ContextModul' => $parameter['modul']]);




                $GLOBALS ['isCal'] = True;

                $GLOBALS ['startdate'] = str_replace('-','',$PDatum);//'20201022';

                $startTimestrng = substr($PUhrzeit, 0, 5);
                $startTimestrng2 = str_replace(':','',$startTimestrng);
                $GLOBALS ['starttime'] = $startTimestrng2-200; //'1400';

                $GLOBALS ['enddate'] = str_replace('-','',$PDatum);//'20201022';

                $endTimestrng = substr($PUhrzeit, -5);
                $endTimestrng2 = str_replace(':','',$endTimestrng);
                $GLOBALS ['endtime'] = $endTimestrng2-200; //'1600';

                $GLOBALS ['title'] =  $ModulName;//'ModulName';
                $GLOBALS ['location'] = $PRaum;//'ZHG';

                return 'Die ' . $ModulName . ' Prüfung findet am ' . $PDatum . ' um ' . $PUhrzeit . ' im Raum ' . $PRaum . ' statt.';
        } catch(Exception $e){
                return $e->getMessage();
        }
        }
    }

    function ModulUhrzeitWochentag($parameter) {

        // Funktion gibt den Wochentag und die Uhrzeit eines Moduls aus

        If($parameter['modul']==''){
            Try{
                $ModulName = Modul::where('Name', session('ContextModul'))->value('Name');
                $Wochentag = Modul::where('Name', session('ContextModul'))->value('Wochentag');
                $Uhrzeit = Modul::where('Name', session('ContextModul'))->value('Uhrzeit');

                return $ModulName . ' findet immer am ' . $Wochentag . ' von ' . $Uhrzeit . ' statt.'; //Aber vielleicht werden zur Zeit Aufzeichnungen auch einfach hochgeladen &#128521;.';
        } catch(Exception $e){
            return $e->getMessage();
        }
        }else{
            Try{
                $ModulName = Modul::where('Name', $parameter['modul'])->value('Name');
                $Wochentag = Modul::where('Name', $parameter['modul'])->value('Wochentag');
                $Uhrzeit = Modul::where('Name', $parameter['modul'])->value('Uhrzeit');

                session(['ContextModul' => $parameter['modul']]);

                return $ModulName . ' findet immer am ' . $Wochentag . ' von ' . $Uhrzeit . ' statt.'; //Aber vielleicht werden zur Zeit Aufzeichnungen auch einfach hochgeladen &#128521;.';
        } catch(Exception $e){
            return $e->getMessage();
    }
    }
    }


    function NaechsteBuchungZeit($parameter) {

        // Funktion zeigt die nächste Buchung an

        Try{
            $dataArray = Buchung::select('Uhrzeit', 'Datum', 'RaumgroesseInPersonen', 'raum_id')->orderBy('Datum', 'desc')->first()->toArray();
            $raumGroesse = $dataArray['RaumgroesseInPersonen'];
            $datum = $dataArray['Datum'];
            $uhrzeit = $dataArray['Uhrzeit'];
            $gebaeude = $dataArray['raum_id'];

            return 'Deine nächste Raumbuchung ist ein ' . $raumGroesse . '-Personen Raum am ' . $datum . ' von ' . $uhrzeit . ' im ' . $gebaeude;
        } catch(Exception $e){
            return $e->getMessage();
        }

    }

    function NewsStudiengangFeed($parameter) {

        // Zeigt die Nachrichten des Studiengangs an

        Try{
            $Studiengang = $parameter['Studiengang'];
            $SNews = Nachrichten::where('NachrichtenID', $Studiengang)->value('Inhalt');

            return $SNews;
        } catch(Exception $e){
            return $e->getMessage();
        }
    }

    function StudiengangAnsprechpartner($parameter) {

        // Sucht den Ansprechpartner für den Studiengang

        Try{
            $Studiengang = $parameter['studiengang'];
            $Ansprechpartner = Studiengang::where('StudiengangID', $parameter['studiengang'])->value('Ansprechpartner');

            return 'Ich glaube für Fragen rund um den Studiengang ' . $Studiengang . ' wendest du dich am besten an ' . $Ansprechpartner . ' &#128578';
        } catch(Exception $e) {
            return $e->getMessage();
        }
    }

    function StudiengangModulkatalog($parameter) {

        // Zeigt den Modulkatalog des Studiengangs

        Try{
            $Studiengang = $parameter['studiengang'];
            $MLink = Studiengang::where('StudiengangID', $parameter['studiengang'])->value('ModulkatalogLink');

            $GLOBALS['isDoc'] = True;
            $GLOBALS['dlink'] = $MLink;

            return 'Ich hab hier einen Modulkatalog online für dich gefunden, unter nachfolgendem Link kannst du den aufrufen &#128077;';
        } catch(Exception $e) {
            return $e->getMessage();
        }
    }

    function StudiengangPruefungsordnung($parameter) {
        Try{
            $Studiengang = $parameter['studiengang'];
            $PLink = Studiengang::where('StudiengangID', $parameter['studiengang'])->value('PruefungsordnungLink');

            $GLOBALS['isDoc'] = True;
            $GLOBALS['dlink'] = $PLink;

            return 'Die offizielle Prüfungsordnung findest du unter diesem Link &#128073;';
        } catch(Exception $e) {
            return $e->getMessage();
        }
    }

}

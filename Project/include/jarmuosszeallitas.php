<div class="col-12">
        <div class="row bg-dark text-white p-2"><h1>Vonat létrehozása</h1></div>
        <div class="row">
            <div class="col-4 mb-4 p-3 border-end border-3" id="tarsasagokHelye">
                <h2>Járművek kiválasztása</h2>
            </div>
            <div class="col-8 mt-2">
                <div class="row" id="adatokUrlap">
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post" encrypt="multipart/form-data" id="vonatAdatok">
                    <div class="col-12" id="urlap">
                        <h2>Vonat adatai</h2>
                        <label for="vonatSzam">Vonatszám</label>
                        <input type="number" name="vonatSzam" id="vonatSzam" class="form-control">
                        <label for="vonatTipus">Vonattípus</label>
                        <input type="text" name="vonatTipus" id="vonatTipus" class="form-control"> 
                        <label for="vonatNev">Vonatnév</label>
                        <input type="text" name="vonatNev" id="vonatNev" class="form-control"><br>
                        <label for="utvonal">Útvonal</label>
                        <textarea name="utvonal" id="utvonal" class="form-control"></textarea>
                    </div>

                    <input type="hidden" id="rejtettInput" name="szerelveny">
                    <div id="vonat" class="col-12 flex-nowrap d-flex overflow-scroll align-items-end p-4 mt-5" name="vonat">
                        

                    </div>
                </div>
                <div class="row mb-5">

                </div>
                <div class="row">
                    <div class="col-6">
                        <button type="submit" class="btn btn-success col-8 p-3" name="vonatBekuld">Beküldés</button>
                    </div>
                    </form>
                    <div class="col-6">
                        <button class="btn btn-danger col-8 p-3" name="torles" onclick="torles()">Törlés</button> 
                    </div>
                    
                </div>
            </div>
        </div>
        </div>
    </div>


<script>

let tarsasagok = [];
let betoltott;
let url = "";

async function apiBetolt() {
    const valasz = await fetch("include/jsonApi.php");
    tarsasagok = await valasz.json();

    const tarsasagokHelye = document.getElementById("tarsasagokHelye");

    for (const x of tarsasagok) {
        const keszDoboz = await betolt(x.eleresiUt, x.divId, x.mappaNev, x.logo);
        tarsasagokHelye.appendChild(keszDoboz);
    }
}
document.addEventListener("DOMContentLoaded", apiBetolt);

async function betolt(fajlNev, divId, mappaNev, logo) {
    const valasz = await fetch(fajlNev);
    const jarmuvek = await valasz.json();

    let tarsasagDoboz = document.createElement("details");
    tarsasagDoboz.className = "border border-black rounded p-3 col-12";

    let cim = document.createElement("summary");
    let tarsasagLogo = document.createElement("img");
    tarsasagLogo.src = logo;
    tarsasagLogo.className = "logo";
    cim.appendChild(tarsasagLogo);
    tarsasagDoboz.appendChild(cim);

    jarmuvek.forEach((e) => {
        let nagyDoboz = document.createElement("div");
        nagyDoboz.classList.add("col-12", "border", "border-black", "rounded", "mb-2", "p-2");

        let reszletek = document.createElement("details");
        let reszletCim = document.createElement("summary");
        reszletCim.innerHTML = "<h4>" + e.nev + "</h4>";
        reszletek.appendChild(reszletCim);

        let nagyKepesdiv = document.createElement("div");
        nagyKepesdiv.classList.add("col-12");

        e.kepek.sort();

        e.kepek.forEach(kep => {
            let kepDoboz = document.createElement("div");
            kepDoboz.addEventListener("click", function() { kivalaszt(this); });
            kepDoboz.classList.add("col-12", "kepesDoboz", "overflow-scroll", "p-3");

            let img = document.createElement("img");
            if (e.nev.includes("mozdony") || e.nev == "Motorkocsik/motorvonatok" || e.nev == "Vezérlőkocsik") {
                img.dataset["vontatojarmu"] = true;
            }
            img.src = "kepek/" + mappaNev + "/" + kep;

            kepDoboz.appendChild(img);
            nagyKepesdiv.appendChild(kepDoboz);
        });

        reszletek.appendChild(nagyKepesdiv);
        nagyDoboz.appendChild(reszletek);
        tarsasagDoboz.appendChild(nagyDoboz);
    });


    return tarsasagDoboz;
}


        function divekLetrehozasa()
        {

        }


        




        /*document.addEventListener("DOMContentLoaded", function() {
            betolt("include/json/MAVforras.json", "kivalasztoListaMAV","MAV","include/logok/MÁV.png");
            betolt("include/json/GYSEVforras.json", "kivalasztoListaGYSEV","GYSEV","include/logok/GYSEV_logo.svg.webp");
            betolt("include/json/OEBBforras.json", "kivalasztoListaOEBB","OEBB","include/logok/ÖBB.svg.webp");
            betolt("include/json/CDforras.json", "kivalasztoListaCD","CD","include/logok/CD_logo.svg.webp");
        });*/

        let jarmuSzam = 0;

        function kivalaszt(obj)
        {

            //console.log(obj.children[0])
            let kep = document.createElement("img")
            kep.src = obj.children[0].src
            kep.classList = obj.children[0].classList;
            kep.addEventListener("contextmenu", (e) => {e.preventDefault()});
            kep.addEventListener("contextmenu", function() {torolEgyjarmuvet(this)})
            kep.addEventListener("dblclick",function(){forgatas(kep)})
            if(jarmuSzam == 0)
            {
                if(obj.children[0].dataset["vontatojarmu"] == "true")
                {
                    document.getElementById("vonat").appendChild(kep);
                    jarmuSzam++;
                }
                else
                {
                    alert("Az első jármű csak mozdony vagy vezérlőkocsi lehet!")
                } 
            }
            else
            {
                document.getElementById("vonat").appendChild(kep);
                jarmuSzam++;
            }


            src();
            


            
        }

        function forgatas(elem)
        {
            if(elem.dataset.forgatott == "true")
            {
                elem.classList.add("nemForgatott");
                elem.style.transform = "scaleX(1)";
                elem.dataset.forgatott = false;
            }
            else
            {
                elem.style = "transform: scaleX(-1);";
                elem.dataset.forgatott = true;
            }



        }        

        function torles()
        {
            document.getElementById("vonat").innerHTML = "";
            document.getElementById("vonatSzam").value = "";
            document.getElementById("vonatTipus").value = ""
            document.getElementById("vonatNev").value = "";
            document.getElementById("utvonal").value = "";
        }


        function torolEgyjarmuvet(obj)
        {
            obj.parentElement.removeChild(obj);
        }


        function src()
        {
            let vonat = document.getElementById("vonat");

            let jarmuvek = Array.from(vonat.children);

            console.log(jarmuvek);

            for(let i = 0;i < jarmuvek.length;i++)
            {
                    let src = jarmuvek[i].src.split("/");
                    console.log();
                    jarmuvek[i].src = "kepek/"+src[src.length-2]+"/"+src[src.length-1];
            }

                

        }


        
            let form = document.getElementById("vonatAdatok");

            form.addEventListener("submit",function(){
                
                let vonat = document.getElementById("vonat");

                let rejtettInput = document.getElementById("rejtettInput");

                rejtettInput.value = vonat.innerHTML.trim();

            })
            //console.log(vonat);


    </script>

    <?php

        

        if ($_SERVER["REQUEST_METHOD"] === "POST")
        {
            
            $file = fopen("include/osszeallitasok.txt","a+");

            $vonatNev = "";
            $vonatTipus = "";
            $vonatSzam = 0;
            $utvonal = "";
            $szerelveny = "";


                if(isset($_POST["vonatNev"]) && htmlspecialchars($_POST["vonatNev"]))
                {
                    $vonatNev = $_POST["vonatNev"];
                }
                if(isset($_POST["vonatTipus"]) && htmlspecialchars($_POST["vonatTipus"]))
                {
                    $vonatTipus = $_POST["vonatTipus"];
                }
                if(isset($_POST["vonatSzam"]) && htmlspecialchars($_POST["vonatSzam"]))
                {
                    $vonatSzam = (int)$_POST["vonatSzam"];
                }
                if(isset($_POST["utvonal"]) && htmlspecialchars($_POST["utvonal"]))
                {
                    $utvonal = $_POST["utvonal"];
                }
                if(isset($_POST["szerelveny"]) && htmlspecialchars($_POST["szerelveny"]))
                {
                    $szerelveny = $_POST["szerelveny"];

                }
            
            $sor = "$vonatSzam\t$vonatNev\t$vonatTipus\t$utvonal\t$szerelveny\n";
        
            fwrite($file,$sor);
            fclose($file);



            
        }

    ?>
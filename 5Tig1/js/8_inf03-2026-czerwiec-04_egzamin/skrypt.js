const przyciskUczestnik = document.getElementById("uczestnik");
const przyciskRezerwacja = document.getElementById("rezerwacja");

const daneKlienta = document.getElementById("daneKlienta");
const daneRezerwacji = document.getElementById("daneRezerwacji");

const imie = document.getElementById("imie");
const nazwisko = document.getElementById("nazwisko");

const osoby = document.getElementById("osoby");
const wylot = document.getElementById("wylot");

const sniadania = document.getElementById("sniadania");
const obiadokolacje = document.getElementById("obiadokolacje");
const allInclusive = document.getElementById("allInclusive");

function uczestnik() {
    przyciskUczestnik.style.backgroundColor = "DodgerBlue";
    przyciskRezerwacja.style.backgroundColor = "SkyBlue";

    imie.disabled = false;
    nazwisko.disabled = false;

    osoby.disabled = true;
    wylot.disabled = true;

    sniadania.disabled = true;
    obiadokolacje.disabled = true;
    allInclusive.disabled = true;
}

function rezerwacja() {
    przyciskUczestnik.style.backgroundColor = "SkyBlue";
    przyciskUczestnik.style.backgroundColor = "DodgerBlue";

    imie.disabled = true;
    nazwisko.disabled = true;

    osoby.disabled = false;
    wylot.disabled = false;

    sniadania.disabled = false;
    obiadokolacje.disabled = false;
    allInclusive.disabled = false;

    const wycieczki = [
        {
            obraz: "1.jpg",
            miejsce: "Barcelona"
        },
        {
            obraz: "2.jpg",
            miejsce: "Rzym"
        },
        {
            obraz: "3.jpg",
            miejsce: "Londyn"
        }
    ];

    let indeks = 0;

    function pokazWycieczke() {
        document.getElementById("zdjecie").src = wycieczki[indeks].miejsce;
        document.getElementById("miejce").innerHTML = wycieczki[indeks].miejsce;
    }

    function poprzednia() {
        indeks--;

        if (indeks < 0) {
            indeks = wycieczki.length -1;
        }

        pokazWycieczke();
    }
}

function nastepna() {
    indeks++;

    if (indeks >= wycieczki.length) {
        indeks = 0;
    }

    pokazWycieczke();
}
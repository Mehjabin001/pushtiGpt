// =========================================
// PushtiGPT: MEAL AND WATER REMINDERS
// Used on dashboard.php
// Works while the dashboard page is open
// =========================================


// meal names and their reminder times (24 hour clock)
let mealNames = ["Breakfast", "Lunch", "Snack", "Dinner"];
let mealTimes = ["08:00", "13:30", "17:00", "21:00"];

let waterGoal = 8;


// today's date as text, for example "2026-11-29"
function getToday() {

    let now = new Date();

    let month = now.getMonth() + 1;
    let day = now.getDate();

    if (month < 10) {
        month = "0" + month;
    }

    if (day < 10) {
        day = "0" + day;
    }

    return now.getFullYear() + "-" + month + "-" + day;
}


// current time as text, for example "13:30"
function getTimeNow() {

    let now = new Date();

    let hour = now.getHours();
    let minute = now.getMinutes();

    if (hour < 10) {
        hour = "0" + hour;
    }

    if (minute < 10) {
        minute = "0" + minute;
    }

    return hour + ":" + minute;
}


// show a reminder message on the page and as an alert
function showReminder(message) {

    document.getElementById("reminderMessage").innerHTML =
        "<b>Reminder:</b> " + message + " (" + getTimeNow() + ")";

    alert("PushtiGPT Reminder\n\n" + message);
}



// =========================================
// WATER
// =========================================

// number of glasses drunk today
function getGlasses() {

    // new day: start again from 0
    if (localStorage.getItem("waterDate") != getToday()) {

        localStorage.setItem("waterDate", getToday());
        localStorage.setItem("waterGlasses", 0);
    }

    return Number(localStorage.getItem("waterGlasses"));
}


function showWater() {

    let glasses = getGlasses();

    let result = "";

    for (let i = 1; i <= waterGoal; i++) {

        if (i <= glasses) {
            result += "<span class='glass glass-full'></span>";
        }
        else {
            result += "<span class='glass'></span>";
        }
    }

    document.getElementById("waterGlasses").innerHTML = result;

    document.getElementById("waterText").innerHTML =
        glasses + " of " + waterGoal + " glasses today";
}


function addGlass() {

    let glasses = getGlasses();

    glasses++;

    localStorage.setItem("waterGlasses", glasses);

    showWater();

    if (glasses == waterGoal) {
        alert("Great! You reached your water goal for today.");
    }
}


function startWater() {

    let minutes = Number(document.getElementById("waterInterval").value);

    // time of the next water reminder (in milliseconds)
    let next = Date.now() + minutes * 60 * 1000;

    localStorage.setItem("waterMinutes", minutes);
    localStorage.setItem("waterNext", next);

    showWaterStatus();
}


function stopWater() {

    localStorage.removeItem("waterMinutes");
    localStorage.removeItem("waterNext");

    showWaterStatus();
}


function showWaterStatus() {

    let minutes = localStorage.getItem("waterMinutes");

    if (minutes == null) {

        document.getElementById("waterStatus").innerHTML = "Water reminder is OFF";
        document.getElementById("waterStatus").className = "status-off";
    }
    else {

        document.getElementById("waterStatus").innerHTML =
            "Water reminder is ON: every " + minutes + " minutes";
        document.getElementById("waterStatus").className = "status-on";

        document.getElementById("waterInterval").value = minutes;
    }
}


function checkWater() {

    let next = localStorage.getItem("waterNext");

    if (next == null) {
        return;
    }

    if (Date.now() >= Number(next)) {

        let minutes = Number(localStorage.getItem("waterMinutes"));

        localStorage.setItem("waterNext", Date.now() + minutes * 60 * 1000);

        showReminder("Time to drink a glass of water.");
    }
}



// =========================================
// MEALS
// =========================================

function showMealTimes() {

    let result = "";

    for (let i = 0; i < mealNames.length; i++) {

        result +=
            "<div class='meal-time'>" +
            "<span>" + mealNames[i] + "</span>" +
            "<strong>" + mealTimes[i] + "</strong>" +
            "</div>";
    }

    document.getElementById("mealTimes").innerHTML = result;
}


function startMeals() {

    localStorage.setItem("mealReminder", "on");

    showMealStatus();
}


function stopMeals() {

    localStorage.setItem("mealReminder", "off");

    showMealStatus();
}


function showMealStatus() {

    if (localStorage.getItem("mealReminder") == "on") {

        document.getElementById("mealStatus").innerHTML = "Meal reminder is ON";
        document.getElementById("mealStatus").className = "status-on";
    }
    else {

        document.getElementById("mealStatus").innerHTML = "Meal reminder is OFF";
        document.getElementById("mealStatus").className = "status-off";
    }
}


function checkMeals() {

    if (localStorage.getItem("mealReminder") != "on") {
        return;
    }

    let timeNow = getTimeNow();

    for (let i = 0; i < mealNames.length; i++) {

        // remind only once for each meal in a day
        let key = "mealDone_" + mealNames[i];

        if (timeNow == mealTimes[i] && localStorage.getItem(key) != getToday()) {

            localStorage.setItem(key, getToday());

            showReminder("It is time for " + mealNames[i] + ". Do not skip your meal!");
        }
    }
}



// =========================================
// START WHEN THE PAGE OPENS
// =========================================

showWater();
showWaterStatus();
showMealTimes();
showMealStatus();

// check the reminders every 20 seconds
setInterval(function () {

    checkWater();
    checkMeals();

}, 20000);

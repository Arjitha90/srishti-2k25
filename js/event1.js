(function () {
    "use strict";


    var modal1 = document.getElementById("id1");
    var modal2 = document.getElementById("id2");
    var modal3 = document.getElementById("id3");
    var modal4 = document.getElementById("id4");
    var modal5 = document.getElementById("id5");
    var modal6 = document.getElementById("id6");
    var modal7 = document.getElementById("id7");
    var modal8 = document.getElementById("id8");
    var modal9 = document.getElementById("id9");
    var modal10 = document.getElementById("id10");
    var modal11 = document.getElementById("id11");


    // Get the button that opens the modal
    var div1 = document.getElementById("div-1");
    var div2 = document.getElementById("div-2");
    var div3 = document.getElementById("div-3");
    var div4 = document.getElementById("div-4");
    var div5 = document.getElementById("div-5");
    var div6 = document.getElementById("div-6");
    var div7 = document.getElementById("div-7");
    var div8 = document.getElementById("div-8");
    var div9 = document.getElementById("div-9");
    var div10 = document.getElementById("div-10");
    var div11 = document.getElementById("div-11");

    // Get the <span> element that closes the modal
    var span1 = document.getElementById("modal_close_1");
    var span2 = document.getElementById("modal_close_2");
    var span3 = document.getElementById("modal_close_3");
    var span4 = document.getElementById("modal_close_4");
    var span5 = document.getElementById("modal_close_5");
    var span6 = document.getElementById("modal_close_6");
    var span7 = document.getElementById("modal_close_7");
    var span8 = document.getElementById("modal_close_8");
    var span9 = document.getElementById("modal_close_9");
    var span10 = document.getElementById("modal_close_10");
    var span11 = document.getElementById("modal_close_11");


    // When the user clicks on the button, open the modal
    div1.onclick = function () {
        // modal1.style.display = "block";
        modal1.style.opacity = "1";
        modal1.style.visibility = "visible";
        modal1.style.pointerEvents = "auto";
        // modal1.style.zIndex="9999";
    }
    div2.onclick = function () {
        modal2.style.opacity = "1";
        modal2.style.visibility = "visible";
        modal2.style.pointerEvents = "auto";
    }
    div3.onclick = function () {
        modal3.style.opacity = "1";
        modal3.style.visibility = "visible";
        modal3.style.pointerEvents = "auto";
    }
    div4.onclick = function () {
        modal4.style.opacity = "1";
        modal4.style.visibility = "visible";
        modal4.style.pointerEvents = "auto";
    }
    div5.onclick = function () {
        modal5.style.opacity = "1";
        modal5.style.visibility = "visible";
        modal5.style.pointerEvents = "auto";
    }
    div6.onclick = function () {
        modal6.style.opacity = "1";
        modal6.style.visibility = "visible";
        modal6.style.pointerEvents = "auto";
    }
    div7.onclick = function () {
        modal7.style.opacity = "1";
        modal7.style.visibility = "visible";
        modal7.style.pointerEvents = "auto";
    }
    div8.onclick = function () {
        modal8.style.opacity = "1";
        modal8.style.visibility = "visible";
        modal8.style.pointerEvents = "auto";
    }
    div9.onclick = function () {
        modal9.style.opacity = "1";
        modal9.style.visibility = "visible";
        modal9.style.pointerEvents = "auto";
    }
    div10.onclick = function () {
        modal10.style.opacity = "1";
        modal10.style.visibility = "visible";
        modal10.style.pointerEvents = "auto";
    }
    div11.onclick = function () {
        modal11.style.opacity = "1";
        modal11.style.visibility = "visible";
        modal11.style.pointerEvents = "auto";
    }
    
    // When the user clicks on <span> (x), close the modal
    span1.onclick = function () {
        // modal1.style.display = "none";
        modal1.style.opacity = "0";
        modal1.style.visibility = "hidden";
    }
    span2.onclick = function () {
        modal2.style.opacity = "0";
        modal2.style.visibility = "hidden";
    }
    span3.onclick = function () {
        // modal3.style.display = "none";
        modal3.style.opacity = "0";
        modal3.style.visibility = "hidden";
    }
    span4.onclick = function () {
        // modal4.style.display = "none";
        modal4.style.opacity = "0";
        modal4.style.visibility = "hidden";
    }
    span5.onclick = function () {
        // modal5.style.display = "none";
        modal5.style.opacity = "0";
        modal5.style.visibility = "hidden";
    }
    span6.onclick = function () {
        // modal6.style.display = "none";
        modal6.style.opacity = "0";
        modal6.style.visibility = "hidden";
    }
    span7.onclick = function () {
        // modal7.style.display = "none";
        modal7.style.opacity = "0";
        modal7.style.visibility = "hidden";
    }
    span8.onclick = function () {
        // modal8.style.display = "none";
        modal8.style.opacity = "0";
        modal8.style.visibility = "hidden";
    }
    span9.onclick = function () {
        // modal9.style.display = "none";
        modal9.style.opacity = "0";
        modal9.style.visibility = "hidden";
    }
    span10.onclick = function () {
        // modal10.style.display = "none";
        modal10.style.opacity = "0";
        modal10.style.visibility = "hidden";
    }
    span11.onclick = function () {
        // modal11.style.display = "none";
        modal11.style.opacity = "0";
        modal11.style.visibility = "hidden";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function (event) {
        if (event.target == modal1) {
            // modal1.style.display = "none";
            modal1.style.opacity = "0";
            modal1.style.visibility = "hidden";
        } if (event.target == modal2) {
            // modal2.style.display = "none";
            modal2.style.opacity = "0";
            modal2.style.visibility = "hidden";
        } if (event.target == modal3) {
            // modal3.style.display = "none";
            modal3.style.opacity = "0";
            modal3.style.visibility = "hidden";
        } if (event.target == modal4) {
            // modal4.style.display = "none";
            modal4.style.opacity = "0";
            modal4.style.visibility = "hidden";
        } if (event.target == modal5) {
            // modal5.style.display = "none";
            modal5.style.opacity = "0";
            modal5.style.visibility = "hidden";
        } if (event.target == modal6) {
            // modal6.style.display = "none";
            modal6.style.opacity = "0";
            modal6.style.visibility = "hidden";
        } if (event.target == modal7) {
            // modal7.style.display = "none";
            modal7.style.opacity = "0";
            modal7.style.visibility = "hidden";
        } if (event.target == modal8) {
            // modal8.style.display = "none";
            modal8.style.opacity = "0";
            modal8.style.visibility = "hidden";
        } if (event.target == modal9) {
            // modal9.style.display = "none";
            modal9.style.opacity = "0";
            modal9.style.visibility = "hidden";
        } if (event.target == modal10) {
            // modal10.style.display = "none";
            modal10.style.opacity = "0";
            modal10.style.visibility = "hidden";
        } if (event.target == modal11) {
            // modal11.style.display = "none";
            modal11.style.opacity = "0";
            modal11.style.visibility = "hidden";
        } 
    }







})()
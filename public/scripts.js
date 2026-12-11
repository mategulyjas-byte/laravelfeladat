        setInterval(function() {
            fetch('/time.php')
                .then(function(idő) {
                    return idő.text();
                })
                .then(function(jelenít) {
                    document.getElementById("ora").innerHTML =  jelenít
                });
        }, 1000);

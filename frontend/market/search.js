var tries=0;
var sFlag=false;
$("#gameSearch").on("submit", function (e) {
    e.preventDefault();
	tries=0;
	term= $("#term").val();
	console.log(term);
	runSearch(term,tries);
	
});
function runSearch(term,tries){
 $.ajax({
        url: "../searchData.php",
        type: "POST",
        data: {
            type: "search_games",
            term: $("#term").val()
        },
        dataType: "json",
        success: function (games) {
	console.log("DATA:::"+games);
            var $table = $("#gamesTable");
            $table.find("tr.result").remove(); 

            if (!Array.isArray(games) || games.length === 0) {
		    //second part of fixing frontend on demand
		if (term.trim().length >= 3 && tries < 2){
			$table.empty();
			$table.append('Looking up requested game...');
			setTimeout(function() { runSearch(term, tries + 1); }, 3000);
		}else{
                	$table.append('<tr class="result"><td colspan="2">No games found</td></tr>');
		}
		return;
            }

            games.forEach(function (g) {
                var $row = $('<tr class="result"></tr>');
                var $link = $("<a></a>")
                    .attr("href", "../games.php?id=" + encodeURIComponent(g.id))
                    .text(g.title);

                $row.append($("<td></td>").append($link));
                $row.append($("<td></td>").text(g.metacritic === null ? "N/A" : g.metacritic));
                $table.append($row);
            });
        },
        error: function (jqXHR, textStatus, error) {
            console.log("ERROR: ", error);
            console.log("ERROR: ", textStatus);
            console.log("ERROR: ", jqXHR);
        }
    });

}

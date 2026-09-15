let selectedValue = "";

function change() {

    let results = Array.from(document.querySelectorAll('#Trombinoscope > div'));
    filiereChecked = document.querySelectorAll('.filtre input:checked');

    // Hide all results
    results.forEach(function(result) {
        result.style.display = 'none';
    });


    if (filiereChecked.length === 0) {
        results.forEach(function(result) {
            result.style.display = 'block';
            document.getElementById("FiltresActives").textContent = "";
        });
            
        return; // Exit the function since there are no filters applied
    }
    
    // Filter results to only those that meet ALL requirements:        
    filtreFiliere(filiereChecked);


    function filtreFiliere(filiereChecked) {
        selectedValue="";
        results = Array.from(filiereChecked).reduce(function(sum, input) {
            const attrib = input.getAttribute("class");

            if(selectedValue!=""){
                selectedValue+=", "+attrib;
            }else{
                selectedValue=attrib;
            }

            return sum.concat(results.filter(function(result) {
                return result.classList.contains(attrib);
            }));
        }, []);
        
    }
    // Show those filtered results:

    results.forEach(function(result) {
        result.style.display = 'block';
    });

    document.getElementById("FiltresActives").textContent = selectedValue;


}

change();


function filtreNom(){

    let results = Array.from(document.querySelectorAll('#Trombinoscope > div'));
    let searchInput = document.getElementById("searchInput");
    let searchTerm = searchInput.value.toLowerCase();

    if(searchTerm!=""){
        document.getElementById("FiltresActives").textContent = "Recherche personnalisée: " + searchTerm;
    }else{
        document.getElementById("FiltresActives").textContent = "Recherche personnalisée";
    }

    // Filter results based on search term
     if (searchTerm !== "") {
        results.forEach(function(result) {
        let id = result.getAttribute("id");
        if (id.includes(searchTerm)) {
            result.style.display = 'block';
        }else{
            result.style.display = 'none';
        }
        });
    } 
}

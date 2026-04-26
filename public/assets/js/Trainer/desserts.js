function searchIngredients(){
    const input = document.getElementById('searchBar');
    const filter = input.value.toLowerCase();
    const tableBody = document.getElementById('ingredientsTableBody');
    const rows = tableBody.getElementsByTagName('tr');

    for(let i =0; i<rows.length; i++){
        const cells = rows[i].getElementsByTagName('td');
        let match = false;
        for(let j=0; j< cells.length; j++){
            if(cells[j]){
                const textValue = cells[j].textContent || cells[j].innerText;
                if(textValue.toLowerCase().indexOf(filter) > -1 ){
                    match = true;
                    break;
                }
            }
        }
        rows[i].style.display = match ? '' : 'none' ;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const searchBar = document.getElementById('searchBar');
    if(searchBar) {
        searchBar.addEventListener('input', searchIngredients);
    }

    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(message => {
        setTimeout(() => {
            message.remove();
        }, 5000); // Remove after 5 seconds
    });
});

const flashMessage = document.getElementById('flash-message');
    if (flashMessage) {
        flashMessage.addEventListener('animationend', () => {
            flashMessage.remove(); // Remove the message element from the DOM
        });
    }

function deleteDessert(id){
    const deletedModal = document.getElementById('deletedModal'); 
    if(confirm('Are you sure you want to delete this dessert?')) {
        window.location.href = `${ROOT}/DessertController/delete/${id}`;
    
    }
}

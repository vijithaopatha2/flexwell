var closebtns = document.getElementsByClassName("close");
var i;

for (i = 0; i < closebtns.length; i++) {
  closebtns[i].addEventListener("click", function() {
    this.parentElement.style.display = 'none';
  });
}


// js for view requests
const popup = document.getElementById('popup');

function openPopup() {
    popup.style.display = 'flex';
}

function closePopup() {
    popup.style.display = 'none';
}

function acceptAction() {
    alert('You accepted the meeting request.');
    closePopup();
}

function declineAction() {
    alert('You declined the meeting request.');
    closePopup();
}

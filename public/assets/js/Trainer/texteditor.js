// Apply formatting commands
function formatText(command) {
    document.execCommand(command, false, null);
  }

  // Change font size
  function setFontSize(size) {
    document.execCommand('fontSize', false, size);
  }

  // Add hyperlink
  function addLink() {
    const url = document.getElementById('linkInput').value;
    if (url) {
      document.execCommand('createLink', false, url);
    } else {
      alert('Please enter a valid URL.');
    }
  }

  // Toggle between edit and preview modes
  function toggleEditMode() {
    const editor = document.getElementById('editor');
    if (editor.contentEditable === "true") {
      editor.contentEditable = "false"; // Switch to preview mode
      alert("Preview mode: Links are now clickable.");
    } else {
      editor.contentEditable = "true"; // Switch to edit mode
      alert("Edit mode: You can now edit the text.");
    }
  }
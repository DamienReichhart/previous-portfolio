/*==================== DARK MODE SECTION ====================*/
// Get the root element of the document
var root = document.querySelector(':root');

// Check which theme to use
const prefersDarkMode = window.matchMedia('(prefers-color-scheme: dark)').matches;

// Set the theme based on the user's preference
if (!prefersDarkMode){
    root.style.setProperty('--first-color', 'hsl(240, 75%, 65%)');
    root.style.setProperty('--second-color', 'hsl(210, 56%, 12%)');
    root.style.setProperty('--third-color', 'white');
}else{
    root.style.setProperty('--first-color', 'white');
    root.style.setProperty('--second-color', 'hsl(240, 75%, 65%)');
    root.style.setProperty('--third-color', 'hsl(210, 56%, 12%)');
}

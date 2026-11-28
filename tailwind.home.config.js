// Homepage build: same tokens and content as the main build, so shared helpers
// (app/Support/ui.php, components) can never lose their classes on the homepage.
module.exports = require('./tailwind.config.js');

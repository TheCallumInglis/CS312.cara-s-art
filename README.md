Artwork System
--------------

### Web App Dev Assessment 2: Artwork System

Implement a full web system to support Cara with handling painting orders. As with all specifications there are likely to be elements that are unclear - you should identify these and raise them in tutorials. Clarifications may be made (additions in red, removals in grey).

An immediate start is possible. All HTML, MySQL, PHP, JavaScript and CSS will be covered by week-6 with the base 60% level fully achievable with HTML, MySQL and PHP that has been covered now.  

The marks for this are in three parts: 1) you should start by completing the 50% solution then build up to the 60% base solution. Once you have a good 60% solution you should move on to the Art and Safety extras and build up the artistic and technical Impression. 

#### Base 50% Solutions - Simple Ordering

Implement the following:

*   A home page for Cara Art that includes a brief description of her and her art with navigation to an art listing page, a track&trace booking page and an admin page for Cara.
    
*   A database table that contains the name, date of completion, width (mm), height (mm), price (£) and a textual description of each piece of art along with an ID.
    
*   A database driven art listing page that:
    

1.  Lists the current art in the database in an HTML table;
2.  An order button on each row of the table that takes the user to a form for the user to place an order - the order form should include fields for name, phone-number, email, postal-address and should show the name and ID of the selected painting from the table.

*   A second database table to store orders with
    

1.  code to add orders in response to the above form;
2.  an admin page for Cara to view the list of orders  - this should be linked to from the homepage and be password protected with a fixed password _letMEin2020_ .

Pages should pass HTML5 validation tests and be accessible. For the base solution you do not need to do any CSS styling.

#### 60% Improved Base - Still text but getting smarter

Rework the listing so that users are presented with only basic info on paintings (name, price and size). Replace the order button with a “More” button that takes the user to a details page with full details (basic plus description), an order button and a back button. 

Change the art listing page to show 12 paintings per page with next and previous page buttons.

Add a database and form for track&trace appointment bookings that are now needed for visitors who wish to view the art at her gallery. This should include name, address, phone number and date / time of appointment.. Change Cara’s admin page to show this information as well as orders.

**You must complete the improved base (60%) solution to a good level before attempting the extras. Extras can be done in any order.**

#### Art Extra - 10% Adding the art itself

Add images to your art database table. Show thumbnails of the art on the listart.php page along with their title. Show large (⅔ screen roughly) images on the details page. Images should not be stored in files but in the database itself using blobs. You should find sample images on the internet but use only Creative-Commons images.

#### Safety Extra - 10% Add Error Correction

Add error correction to the order and track&trace forms using best practice combination of HTML5, JavaScript and PHP.

**In addition all submissions beyond base 60% will be marked on:**

#### Artistic and Technical Impression - 20%

Style the site to look fresh and artistic. All pages and images should be styled to appear nicely on a wide range of screen sizes. The whole site should have a professional feel.

Add technical elements, e.g. a carousel of AJAX images to the home page or live bookings view for track&trace page. You should be careful in extending not to keep the core functionally as specified.

Submission
----------

This is a solo exercise – you may discuss potential solutions with each other but your final submission must be your own. No copying of code permitted except from that provided by the lecturer via MyPlace or Mattermost. This exercise is primarily about HTML, CSS, JavaScript and PHP but you are free to use any web development frameworks and extensions that you feel would help, but these are not needed and support from staff will be limited. 

Final code must all be on DEVWEB and must be pushed to your wadass2 GitLab repository - you should push regularly throughout the exercise. As an additional privacy measure you should create a folder on devweb with a random name to work in (e.g. using Mark's [random generator](https://devweb3000.cis.strath.ac.uk/~aes02112/312/random.php)).

You should submit a single page PDF file on MyPlace. The PDF should include the following:

*   Your name and student registration number
    
*   A clear statement of what level you achieved, e.g. “I have achieved Improved Base 60% solution plus the Art Extra and some error checking on orders form”.
    
*   A clear statement of what you have done for Artistic and Technical Effort, e.g. “I have added styling throughout and added a carousel of AJAX fed images to home page”.
    
*   The URL of your code main index page on DEVWEB
    
*   The following statement: 
    

*   _This submission is entirely my own work. No code has been copied from classmates or from internet sources. The final version of the code has been pushed to the wadass2 GitLab._
    

Please try to have the URL clickable – normally the easiest is to create the PDF in a word processor, paste the URL the just hit space and it will auto add the link (if not you can usually add the link) – then save as PDF from the word processor.

Standard late submission penalties apply. Requests for extensions should be made through MyPlace and should be accompanied by evidence - medical certification is required for significant extensions and should be lodged on MyPlace

See lecture notes, videos and the course book for help in addition to referring to w3schools and PHPManual (but without copying!). Labs should be booked and used for help.

  

### Feedback and marks return

Marks will be released by Thursday, 17 December 2020, 9:00 PM.

[![Picture of Mark Dunlop](https://classes.myplace.strath.ac.uk/pluginfile.php/396867/user/icon/strathclyde/f2?rev=7523820 "Picture of Mark Dunlop")](https://classes.myplace.strath.ac.uk/user/view.php?id=43168&course=15895)!(https://classes.myplace.strath.ac.uk/theme/image.php/strathclyde/core/1600760951/spacer) Mark Dunlop is responsible for returning marks and feedback
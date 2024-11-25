<?php
  use Config\Session;

  /**
   * Draws a button.
   * @param string $text the content of the button
   * @param string $type the type of the button
   * @param string $id the (optional) HTML identifier of the button
   * @param string[] $classes array containing the (optional) HTML classes of the button
   */
  function drawButton(string $text, string $type = "submit", string $id = "", array $classes = []) { ?>
    <button
      type="<?=$type?>"
      <?php
        // set the id
        if (!empty($id)) {
            echo " id=\"$id\"";
        }

        // set the classes
        echo ' class="' . implode(' ', array_merge(['button'], $classes)) . '"';
      ?>
    >
      <?=$text?>
    </button>
  <?php }

  /**
   * Draws an image that doubles as a button.
   * @param string $src the path to the image
   * @param string $alt the alternate text that describes the image
   * @param string $id the (optional) HTML identifier of the button
   * @param string[] $classes array containing the (optional) HTML classes of the button
   */
  function drawImageButton(string $src, string $alt, string $id = "", array $classes = []) { ?>
    <input
      type="image"
      src="<?=$src?>"
      alt="<?=$alt?>"
      <?php
        // set the id
        if (!empty($id)) {
          echo " id=\"$id\"";
        }

        // set the classes
        echo ' class="' . implode(' ', $classes) . '"';
      ?>
    >
  <?php }

  /**
   * Draws an anchor that is styled like a button.
   * @param string $href the URL of the page the link redirects to
   * @param string $text the content of the anchor
   * @param string $id the (optional) HTML identifier of the anchor
   * @param string[] $classes array containing the (optional) HTML classes of the anchor
   */
  function drawAnchorButton(string $href, string $text, string $id = "", array $classes = []) { ?>
    <a
      href="<?=$href?>"
      role="button"
      <?php
        // set the id
        if (!empty($id)) {
            echo " id=\"$id\"";
        }

        // set the classes
        echo ' class="' . implode(' ', array_merge(['button'], $classes)) . '"';
      ?>
    >
      <?=$text?>
    </a>
  <?php }
    
  /**
   * Draws an anchor that contains an image.
   * @param string $href the URL of the page the link redirects to
   * @param string $src the path to the image
   * @param string $alt the alternate text that describes the image
   * @param string $id the (optional) HTML identifier of the anchor
   * @param string[] $classes array containing the (optional) HTML classes of the image
   */
  function drawAnchorImage(string $href, string $src, string $alt, string $id = "", array $classes = []) { ?>
    <a
      href="<?=$href?>"
      <?php
        // set the id
        if (!empty($id)) {
            echo " id=\"$id\"";
        }
      ?>
    >
      <img
        src="<?=$src?>"
        alt="<?=$alt?>" 
        <?php
          // set the classes
          if (!empty($classes)) {
              echo ' class="' . implode(' ', $classes) . '"';
          }
        ?>  
      >
      </a>
    <?php }
/**
 * Draws the header of a page.
 */
function drawHeader() { ?>
  <!DOCTYPE html>
  <html lang="pt">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title><?='askLEIC'?></title>
      <link rel="icon" type="image/x-icon" href="logo.ico" />
      <link rel="stylesheet" href="../css/app.css">
</head>
    </head>
    <body>
      <header>
        <?php
          drawAnchorImage(
            "../",
            'logo.png',
            'askLEIC logo',
            "",
            ['logo']
          );
        ?>
      </header>
      <main>
      </main>
    </body>
  </html>
<?php } ?>
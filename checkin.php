<?php
  $siteName = "FamBam";
  $today = date("F j, Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo $siteName; ?> | Check-In</title>

  <style>
    body { font-family: Arial, sans-serif; background:#0b1220; color:#e8eefc; margin:0; }
    .wrap { max-width: 820px; margin: 0 auto; padding: 22px; }
    .card { background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12);
            border-radius: 14px; padding: 16px; }
    label { display:block; margin: 12px 0 6px; }
    select, input { width:100%; padding: 10px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.18);
                    background: rgba(0,0,0,0.2); color:#e8eefc; }
    button { margin-top: 14px; padding: 10px 14px; border-radius: 12px; border:none; cursor:pointer;
             background:#4f7cff; color:white; font-weight:700; }
    #msg { display:none; margin-top: 12px; padding: 12px; border-radius: 12px;
           border: 1px solid rgba(255,255,255,0.18); background: rgba(255,255,255,0.07); }
  </style>

  <!-- jQuery library (Requirement: jQuery on a PHP page) -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>
  <div class="wrap">
    <h1><?php echo $siteName; ?></h1>
    <p style="opacity:.85;">Daily Check-In • <?php echo $today; ?></p>

    <div class="card">
      <form id="checkinForm" method="post" action="#">
        <label for="mood">Mood</label>
        <select id="mood" name="mood">
          <option value="">Select...</option>
          <option value="Low">Low</option>
          <option value="Neutral">Neutral</option>
          <option value="Good">Good</option>
        </select>

        <label for="energy">Energy</label>
        <select id="energy" name="energy">
          <option value="">Select...</option>
          <option value="Tired">Tired</option>
          <option value="Okay">Okay</option>
          <option value="Wired">Wired</option>
        </select>

        <button type="submit">Save Check-In</button>
      </form>

      <div id="msg"></div>
    </div>
  </div>

  <script>
    $(document).ready(function () {                 // Wait until the page finishes loading

      $("#checkinForm").on("submit", function (e) { // Listen for the form's submit event
        e.preventDefault();                         // Stop the page from reloading (no real submit)

        const moodVal = $("#mood").val();           // Read the selected value from the Mood dropdown
        const energyVal = $("#energy").val();       // Read the selected value from the Energy dropdown

        $("#msg").hide().text("");                  // Hide the message box and clear any old text

        if (moodVal === "" || energyVal === "") {   // Check if either dropdown was not selected
          $("#msg").text("Please select both Mood and Energy.").show(); // Show an error message
          return;                                   // Stop running the rest of the code
        }

        const summary = "Saved (demo): Mood = " + moodVal + ", Energy = " + energyVal; // Build a summary string

        $("#msg").text(summary).show();             // Display the success summary message
      });

    });
  </script>
</body>
</html>

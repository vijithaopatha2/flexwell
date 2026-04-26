document.addEventListener("DOMContentLoaded", function () {
    const searchButton = document.getElementById("searchButton");
    const searchResults = document.getElementById("searchResults");
    const loadingIndicator = document.getElementById("loading");
    const detailsContainer = document.getElementById("detailsContainer");
    const foodName = document.getElementById("foodName");

    const dessertImageInput = document.getElementById("DessertImage");
    const imagePreview = document.getElementById("imagePreview");

    if(dessertImageInput){
      
    }

    dessertImageInput.addEventListener("change", function () {
      const file = this.files[0];
      if (file) {
          const reader = new FileReader();

          reader.onload = function (e) {
              imagePreview.src = e.target.result;
              imagePreview.style.display = "block"; // Show the image preview
          };

          reader.readAsDataURL(file); // Read the file as a data URL
      } else {
          imagePreview.src = "#";
          imagePreview.style.display = "none"; // Hide the image preview if no file is selected
      }
  });

    // Base URL for the FoodData Central API
    const baseUrl = "https://api.nal.usda.gov/fdc/v1";

    // Search for foods
    searchButton.addEventListener("click", async function () {
      const apiKey = "uDduQdjgfybWAl0uMfCDjRo0EVUPbMtqj5qvWRGZ";
      const searchQuery = document
        .getElementById("searchQuery")
        .value.trim();

      // Validate inputs
      if (!apiKey) {
        searchResults.innerHTML =
          '<span class="error">Please enter your API key</span>';
        return;
      }

      if (!searchQuery) {
        searchResults.innerHTML =
          '<span class="error">Please enter a food to search for</span>';
        return;
      }

      // Hide previous details
      detailsContainer.style.display = "none";

      // Show loading indicator
      loadingIndicator.style.display = "block";
      searchResults.innerHTML = "Searching...";

      try {
        // Build the search URL with query parameter for API key
        const searchUrl = `${baseUrl}/foods/search?query=${encodeURIComponent(
          searchQuery
        )}&dataType=Foundation,SR%20Legacy,Survey%20(FNDDS)&pageSize=10&api_key=${apiKey}`;

        const response = await fetch(searchUrl);

        if (!response.ok) {
          throw new Error(
            `API request failed with status: ${response.status}`
          );
        }

        const data = await response.json();

        // Display the search results
        if (data.foods && data.foods.length > 0) {
          let resultsHtml = "";
          data.foods.forEach((food) => {
            resultsHtml += `
                            <div class="food-item" data-id="${food.fdcId}">
                                <h3>${food.description}</h3>
                            </div>
                        `;
          });
          searchResults.innerHTML = resultsHtml;

          // Add click event listeners to food items
          document.querySelectorAll(".food-item").forEach((item) => {
            item.addEventListener("click", (event) => {
              const foodId = event.currentTarget.getAttribute("data-id");
              getFoodDetails(foodId, apiKey);
            });
          }); 
        } else {
          searchResults.innerHTML =
            "<p>No results found. Try a different search term.</p>";
        }
      } catch (error) {
        searchResults.innerHTML = `<span class="error">Error: ${error.message}</span><br><br>
                    <p>Common issues:</p>
                    <ul>
                        <li>Make sure your API key is correct</li>
                        <li>Check your internet connection</li>
                        <li>The FoodData Central API may be experiencing issues</li>
                    </ul>`;
        console.error("API request failed:", error);
      } finally {
        loadingIndicator.style.display = "none";
      }
    });

    // Get detailed nutritional information for a specific food
    async function getFoodDetails(foodId, apiKey) {
      // Show loading indicator
      loadingIndicator.style.display = "block";
      detailsContainer.style.display = "none";

      // Reset macro values
      document.getElementById("protein").textContent = "--";
      document.getElementById("carbs").textContent = "--";
      document.getElementById("fat").textContent = "--";
      document.getElementById("calorieValue").textContent = "--";

      try {
        // Build the food details URL with query parameter for API key
        const detailsUrl = `${baseUrl}/food/${foodId}?format=full&api_key=${apiKey}`;

        const response = await fetch(detailsUrl);

        if (!response.ok) {
          throw new Error(
            `API request failed with status: ${response.status}`
          );
        }

        const food = await response.json();
        console.log("Food details:", food);

        detailsContainer.dataset.foodData = JSON.stringify(food);

        // Store the complete food data as a data attribute to use later
        const foodData = JSON.stringify(food);

        // Extract portion information and create a selector
        let portionSelectorHtml = "";
        let defaultPortionIndex = 0;

        if (food.foodPortions && food.foodPortions.length > 0) {
          portionSelectorHtml =
            '<div class="portion-selector"><label for="portionSelect">Select portion: </label><select id="portionSelect">';

          food.foodPortions.forEach((portion, index) => {
            const description =
              portion.portionDescription || "No description";
            const gramWeight = portion.gramWeight || 0;
            portionSelectorHtml += `<option value="${index}" data-weight="${gramWeight}">${description} (${gramWeight}g)</option>`;
          });

          // Add a 100g reference option
          portionSelectorHtml += `<option value="100g" data-weight="100">100g (Reference)</option>`;

          portionSelectorHtml += "</select></div>";
        } else {
          portionSelectorHtml =
            "<p>No portion information available. Showing nutrients per 100g.</p>";
        }

        // Display food name and portion selector
        foodName.innerHTML = `
                    <h3>${food.description}</h3>
                    ${portionSelectorHtml}
                    <div id="selectedPortionInfo"></div>
                `;

        // Store the base nutrient values (as displayed in the API, typically per 100g)
        const baseNutrients = {};

        // Check if food has nutrient data
        if (food.foodNutrients && food.foodNutrients.length > 0) {
          // Map for specific macros we want to display
          const nutrientMap = {
            Protein: "protein",
            "Carbohydrate, by difference": "carbs",
            "Total lipid (fat)": "fat",
            Energy: "calorieValue",
          };

          // Extract base nutrient values
          food.foodNutrients.forEach((nutrient) => {
            if (!nutrient.nutrient) return;

            const name = nutrient.nutrient.name;
            const amount = nutrient.amount || 0;

            for (const [key, elementId] of Object.entries(nutrientMap)) {
              if (name.includes(key)) {
                baseNutrients[elementId] = amount;
                document.getElementById(elementId).textContent =
                  Math.round(amount * 10) / 10; // Round to 1 decimal place
              }
            }
          });

          // Add event listener to the portion selector
          const portionSelect = document.getElementById("portionSelect");
          if (portionSelect) {
            portionSelect.addEventListener("change", function () {
              updateNutrientsForPortion(baseNutrients, this);
            });

            // Trigger initial calculation with the default portion
            updateNutrientsForPortion(baseNutrients, portionSelect);
          }

          detailsContainer.style.display = "block";
        } else {
          foodName.innerHTML = `<h3>${food.description}</h3>${portionSelectorHtml}<p>No nutritional information available for this food.</p>`;
          detailsContainer.style.display = "block";
        }
      } catch (error) {
        foodName.innerHTML = `<h3>Error</h3><span class="error">${error.message}</span>`;
        detailsContainer.style.display = "block";
        console.error("API request failed:", error);
      } finally {
        loadingIndicator.style.display = "none";
      }
    }

    function updateNutrientsForPortion(baseNutrients, selectElement) {
      const selectedOption =
        selectElement.options[selectElement.selectedIndex];
      const portionWeight = parseFloat(
        selectedOption.getAttribute("data-weight")
      );
      const portionDescription = selectedOption.text;

      // Display the selected portion information
      document.getElementById(
        "selectedPortionInfo"
      ).innerHTML = `<p>Showing nutrition for: <strong>${portionDescription}</strong></p>`;

      // Default reference weight (usually 100g)
      const referenceWeight = 100;

      // Check if we have valid weights
      if (isNaN(portionWeight)) {
        console.error("Invalid portion weight");
        return;
      }

      // Calculate the ratio for scaling nutrient values
      const ratio = portionWeight / referenceWeight;

      // Update displayed nutrient values
      for (const [elementId, baseValue] of Object.entries(baseNutrients)) {
        const scaledValue = baseValue * ratio;
        document.getElementById(elementId).textContent =
          Math.round(scaledValue * 10) / 10; // Round to 1 decimal place
      }
    }

    const addDessertBtn = document.getElementById("addDessertBtn");
    if (addDessertBtn) {
      addDessertBtn.addEventListener("click", function () {
        const foodData = JSON.parse(detailsContainer.dataset.foodData);
        let portionWeight, portionDescription;
        const portionSelect = document.getElementById("portionSelect");
        if (portionSelect) {
            const selectedOption = portionSelect.options[portionSelect.selectedIndex];
            portionWeight = parseFloat(selectedOption.getAttribute("data-weight"));
            portionDescription = selectedOption.text;
        } else {
            // Default to 100g if no portion data
            portionWeight = 100;
            portionDescription = "100g (Default)";
        }

        const form = document.createElement("form");
        form.method = "POST";
        form.action = `${ROOT}/DessertController/create`;
        form.enctype = "multipart/form-data"; 

        // Add form fields
        form.innerHTML = `
            <input type="hidden" name="DessertName" value="${foodData.description}">
            <input type="hidden" name="PortionDescription" value="${portionDescription}">
            <input type="hidden" name="PortionWeight" value="${portionWeight}">
            <input type="hidden" name="Calories" value="${document.getElementById("calorieValue").textContent}">
            <input type="hidden" name="Carbs" value="${document.getElementById("carbs").textContent}">
            <input type="hidden" name="Fat" value="${document.getElementById("fat").textContent}">
            <input type="hidden" name="Protein" value="${document.getElementById("protein").textContent}">
        `;

        const dessertImageInput = document.getElementById("DessertImage");
        if (dessertImageInput && dessertImageInput.files.length > 0) {
            const fileInput = document.createElement("input");
            fileInput.type = "file";
            fileInput.name = "DessertImage";
            fileInput.files = dessertImageInput.files; // Attach the selected file
            form.appendChild(fileInput);
        }

        // Append the form to the body and submit it
        document.body.appendChild(form);
        form.submit();
      });
    }
  });
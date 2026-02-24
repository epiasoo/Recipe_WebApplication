let searchBtn = document.querySelector(".searchBtn");
let closeBtn = document.querySelector(".closeBtn");
let searchBox = document.querySelector(".search-box");

searchBtn.onclick = function () {
  searchBox.classList.add("active");
  closeBtn.classList.add("active");
  searchBtn.classList.add("active");
};

closeBtn.onclick = function () {
  searchBox.classList.remove("active");
  closeBtn.classList.remove("active");
  searchBtn.classList.remove("active");
};

//populating datalist (autocomplete)
$(document).ready(function () {
  function populateRecipeNames(recipeNames) {
    const dataList = document.getElementById("recipeNames");
    dataList.innerHTML = ""; // Clear existing options

    recipeNames.forEach((recipeName) => {
      const option = document.createElement("option");
      option.value = recipeName;
      dataList.appendChild(option);
    });
  }

  function fetchRecipeNames() {
    $.ajax({
      url: "api/fetchRecipeNameApi.php", // Replace with your API endpoint to fetch recipe names
      method: "GET",
      dataType: "json",
      success: function (data) {
        console.log("Data received:", data); // Log the received data
        populateRecipeNames(data);
        console.log("Recipe names:", data);
      },
      error: function (err) {
        console.error("Error fetching recipe names:", err);
      },
    });
  }
  fetchRecipeNames();
});

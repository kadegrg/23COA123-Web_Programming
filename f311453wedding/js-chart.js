// Define a function to create a chart
function getChart(labels, data, id) {
    // Use jQuery to select the canvas element with the given ID
    // Use [0] to get the actual DOM element from the jQuery object
    let ctx = $('#' + id)[0].getContext('2d');

    // Create a new Chart object
    // The first argument is the 2D drawing context of the canvas
    // The second argument is an object that defines the properties of the chart
    let reviewChart = new Chart(ctx, {
        // The type of the chart (bar, line, pie, etc.)
        type: 'bar',

        // The data for the chart
        data: {
            // The labels for the x-axis
            labels: labels,

            // The datasets to display on the chart
            datasets: [{
                // The label for the dataset
                label: 'Review Scores',

                // The data for the dataset
                data: data,

                // The color of the bars
                backgroundColor: 'rgba(75, 192, 192, 0.2)',

                // The color of the borders of the bars
                borderColor: 'rgba(75, 192, 192, 1)',

                // The width of the borders of the bars
                borderWidth: 1
            }]
        },

        // The options for the chart
        options: {
            // The scales for the chart
            scales: {
                // The y-axis
                y: {
                    // Start the y-axis at 0
                    beginAtZero: true
                }
            }
        }
    });
}
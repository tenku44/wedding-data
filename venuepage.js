function fetchData(subsection) {
    const content_box = document.querySelector('.tab-content');
    console.log("Fetching data for subsection:", subsection);
    content_box.replaceChildren();

    const params = window.location.search;
    const urlParams = new URLSearchParams(params);
    const venue_id = urlParams.get('venue_id');

    const httpRequest = new XMLHttpRequest();
    httpRequest.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            console.log(httpRequest.responseText)
            const responseData = JSON.parse(httpRequest.responseText);
            const breh = document.createElement('pre');
            // breh.textContent = JSON.stringify(responseData, null, 2);
            content_box.appendChild(breh);

            switch(subsection) {
                case 'catering':
                    console.log("Catering data requested");
                    cateringData(responseData, venue_id);
                    break;
                case 'reviews':
                    console.log("Reviews data requested");
                    reviewGraph(responseData, venue_id);
                    break;
                case 'catering':
                    console.log("Charts data requested");
                    break;
            }
        }
    };
    httpRequest.open("GET", "subven.php?cat=" + subsection + "&venue_id=" + venue_id, true);
    httpRequest.send();


}

function reviewGraph(data, current_id) {
  
  
    const canvas = document.createElement('canvas');
    canvas.id = 'myChart';

    const content_box = document.querySelector('.tab-content');

    const context = document.createElement('h4');
    context.textContent = "Compare the average rating of the venues. Your chosen venue is in red.";
    content_box.appendChild(context);

    content_box.appendChild(canvas);
    const ctx = document.getElementById('myChart');

    data.sort((a, b) => parseFloat(a.avg_score) - parseFloat(b.avg_score));
    const colors = data.map(row => row.venue_id === current_id ? 'red' : 'blue');

    new Chart(ctx, {
        type: 'bar',
        data: {
          labels: data.map(row => row.name),
          datasets: [{
            label: 'Average Rating out of 10',
            data: data.map(row => parseFloat(row.avg_score)),
            backgroundColor: colors,
            borderWidth: 1
          }]
        },
        options: {
          scales: {
            y: {
              beginAtZero: true
            }
          }
        }
      });

console.log("Graph created");
}

function cateringData(data, current_id) {
  const content_box = document.querySelector('.tab-content');
  const context = document.createElement('h4');
  context.textContent = "These are the following catering options available for your chosen venue.";
  content_box.appendChild(context);

  data.forEach(function(item) {
    const caterdata = `Catering grade (${item.grade}): Price (${item.cost})`;
    const paragraph = document.createElement('p');
    paragraph.textContent = caterdata;
    content_box.appendChild(paragraph)

  })

}

document.addEventListener('DOMContentLoaded', function() {
    var menuItems = document.querySelectorAll('.tablenav-tabs a');

    menuItems.forEach(function(item) {
        item.addEventListener('click', function(event) {
            event.preventDefault();

            fetchData(item.id)

        });
    });
});

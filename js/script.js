const selects = document.querySelectorAll("select");
const barra = document.getElementById("barra");

selects.forEach(select => {
    select.addEventListener("change", () => {
        let total = selects.length;
        let respondidas = 0;
        selects.forEach(s => {
            if (s.value !== "") respondidas++;
        });
        let progreso = (respondidas / total) * 100;
        barra.style.width = progreso + "%";
    });
});
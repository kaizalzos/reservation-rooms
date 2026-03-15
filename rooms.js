window.onload = function() {
    const rooms = [
        { name: "Room 1", capacity: 20 },
        { name: "Room 2", capacity: 5 },
        { name: "Room 3", capacity: 5 },
        { name: "Room 4", capacity: 5 },
        { name: "Room 5", capacity: 5 },
        { name: "Room 6", capacity: 5 },
        { name: "Room 7", capacity: 5 }
    ];

    const roomsContainer = document.querySelector(".rooms-container");
    if(!roomsContainer){
        console.error("rooms-container not found!");
        return;
    }

    rooms.forEach(room => {
        const card = document.createElement("div");
        card.className = "room-card";
        card.innerHTML = `
            <h3>${room.name}</h3>
            <p>Capacity: ${room.capacity}</p>
        `;
        card.addEventListener("click", () => {
            window.location.href = `reserve.php?room=${encodeURIComponent(room.name)}`;
        });
        roomsContainer.appendChild(card);
    });
};
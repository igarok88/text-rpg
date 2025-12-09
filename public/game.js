// Вставь сюда UUID своего героя из базы!
const HERO_ID = "a0eebc99-9c0b-4ef8-bb6d-6bb9bd380a11";

function log(message) {
  const logDiv = document.getElementById("log");
  logDiv.innerHTML += `<div>> ${message}</div>`;
  logDiv.scrollTop = logDiv.scrollHeight;
}

function updateUI(data) {
  // --- ОБНОВЛЕНИЕ ГЕРОЯ ---
  if (data.heroState) {
    // Имя
    const heroNameEl = document.getElementById("hero-name");
    if (heroNameEl) heroNameEl.innerText = data.heroState.name;

    // Строка ХП (100/100)
    const heroTextEl = document.getElementById("hero-hp-text");
    if (heroTextEl) {
      heroTextEl.innerText = `${data.heroState.hp}/${data.heroState.max_hp}`;
    } else {
      console.error("ОШИБКА: Не найден элемент id='hero-hp-text'");
    }

    // Полоска
    const heroBarEl = document.getElementById("hero-hp-bar");
    if (heroBarEl) {
      const pct = Math.max(
        0,
        (data.heroState.hp / data.heroState.max_hp) * 100
      );
      heroBarEl.style.width = `${pct}%`;
    }
  }

  // --- ОБНОВЛЕНИЕ МОНСТРА ---
  const monsterContainer = document.getElementById("monster-container");

  if (data.monsterState) {
    if (monsterContainer) monsterContainer.style.opacity = "1";

    document.getElementById("monster-name").innerText = data.monsterState.name;

    // Строка ХП Монстра
    const monsterTextEl = document.getElementById("monster-hp-text");
    if (monsterTextEl) {
      monsterTextEl.innerText = `${data.monsterState.hp}/${data.monsterState.max_hp}`;
    }

    // Полоска Монстра
    const monsterBarEl = document.getElementById("monster-hp-bar");
    if (monsterBarEl) {
      const pct = Math.max(
        0,
        (data.monsterState.hp / data.monsterState.max_hp) * 100
      );
      monsterBarEl.style.width = `${pct}%`;
    }
  } else {
    if (monsterContainer) monsterContainer.style.opacity = "0.5";
    document.getElementById("monster-name").innerText = "No Enemy";
    document.getElementById("monster-hp-text").innerText = "???";
    document.getElementById("monster-hp-bar").style.width = "0%";
  }
}

async function attack() {
  try {
    const response = await fetch("/api/battle/attack", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ hero_id: HERO_ID }),
    });

    // Если сервер вернул ошибку 500/400
    if (!response.ok) {
      const errorData = await response.json();
      throw new Error(errorData.error || "Ошибка сервера");
    }

    const result = await response.json();
    updateUI(result);
    if (result.message) log(result.message);
  } catch (error) {
    log("ОШИБКА: " + error.message);
    console.error(error);
  }
}

async function init() {
  try {
    const response = await fetch(`/api/hero?id=${HERO_ID}`);
    if (!response.ok) throw new Error("Hero not found");
    const data = await response.json();
    updateUI(data);
    if (data.message) log(data.message);
    else log("Герой готов.");
  } catch (e) {
    log("Ошибка старта: " + e.message);
  }
}

init();

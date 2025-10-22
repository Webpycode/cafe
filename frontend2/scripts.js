// Базовый URL API
const API_URL = "http://bvynhjb-m2.wsr.ru/api-cafe";

// Токен авторизации
let token = localStorage.getItem("userToken");

// Обработчик формы входа
document.getElementById("loginForm")?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const login = document.getElementById("login").value;
    const password = document.getElementById("password").value;

    try {
        // Отправляем POST-запрос на API для входа
        const response = await fetch(`${API_URL}/login`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ login, password })
        });

        if (response.ok) {
            const data = await response.json();
            token = data.data?.user_token; // Сохраняем токен

            // Сохраняем токен в localStorage
            localStorage.setItem("userToken", token);

            const roleId = data.data?.role_id; // Получаем роль пользователя

            // Перенаправляем пользователя на соответствующую страницу
            if (roleId === 1) {
                window.location.href = "admin.html"; // Администратор
            } else if (roleId === 2) {
                window.location.href = "waiter.html"; // Официант
            } else if (roleId === 3) {
                window.location.href = "cook.html"; // Повар
            } else {
                alert("Неизвестная роль пользователя.");
            }
        } else {
            const errorData = await response.json();
            document.getElementById("errorMessage").textContent = errorData.error?.message || "Ошибка входа.";
        }
    } catch (error) {
        console.error("Error during login:", error);
        alert("Произошла ошибка при входе.");
    }
});
// Обработчик кнопки "Выход"
document.getElementById("logoutButton")?.addEventListener("click", () => {
    // Очищаем токен
    localStorage.removeItem("userToken");
    window.location.href = "index.html";
});
// Функции для навигации
function navigateToEmployees() {
    window.location.href = "employees.html"; // Перенаправление на страницу сотрудников
}

function navigateToShifts() {
    window.location.href = "shifts.html"; // Перенаправление на страницу смен
}

function navigateToOrders() {
    window.location.href = "orders.html"; // Перенаправление на страницу заказов
}

// Функция для управления сотрудниками
// Функция для управления сотрудниками
// Функция для управления сотрудниками
async function manageEmployees() {
    const employeesContainer = document.getElementById("employeesContainer");
    const employeesTableBody = document.getElementById("employeesTableBody");

    // Очищаем таблицу
    employeesTableBody.innerHTML = "";

    try {
        console.log("Загружаем список сотрудников..."); // Отладочная информация

        // Загружаем список сотрудников
        const response = await fetch(`${API_URL}/user`, {
            method: "GET",
            headers: {
                Authorization: `Bearer ${token}`
            }
        });

        console.log("Response status:", response.status); // Отладочная информация

        if (response.ok) {
            const data = await response.json();
            console.log("Server response:", data); // Отладочная информация

            const employees = Array.isArray(data) ? data : []; // Убедимся, что данные — массив

            // Проверяем, что данные не пустые
            if (employees.length === 0) {
                alert("Список сотрудников пуст.");
                return;
            }

            // Отображаем сотрудников в таблице
            employees.forEach(employee => {
                const row = document.createElement("tr");

                // ID
                const idCell = document.createElement("td");
                idCell.textContent = employee.id || "Нет ID";
                row.appendChild(idCell);

                // Имя
                const nameCell = document.createElement("td");
                nameCell.textContent = employee.name || "Нет имени";
                row.appendChild(nameCell);

                // Логин
                const loginCell = document.createElement("td");
                loginCell.textContent = employee.login || "Нет логина";
                row.appendChild(loginCell);

                // Статус
                const statusCell = document.createElement("td");
                statusCell.textContent = employee.status || "Неизвестный статус";
                row.appendChild(statusCell);

                // Группа (роль)
                const groupCell = document.createElement("td");
                groupCell.textContent = employee.group || "Неизвестная роль";
                row.appendChild(groupCell);

                employeesTableBody.appendChild(row);
            });

            // Показываем контейнер с таблицей
            employeesContainer.style.display = "block";
        } else {
            const errorData = await response.json();
            console.error("Error response:", errorData); // Отладочная информация
            alert(`Ошибка загрузки сотрудников: ${errorData.error?.message || "Неизвестная ошибка"}`);
        }
    } catch (error) {
        console.error("Error during fetching employees:", error); // Отладочная информация
        alert("Произошла ошибка при загрузке сотрудников.");
    }
}
// Функция для добавления сотрудника
// Функция для добавления сотрудника
function showAddEmployeeForm() {
    const addEmployeeForm = document.getElementById("addEmployeeForm");
    addEmployeeForm.style.display = "block";
}

// Функция для скрытия формы добавления сотрудника
function hideAddEmployeeForm() {
    const addEmployeeForm = document.getElementById("addEmployeeForm");
    addEmployeeForm.style.display = "none";
}

// Функция для добавления сотрудника
async function addEmployee() {
    const name = document.getElementById("name").value;
    const login = document.getElementById("login").value;
    const password = document.getElementById("password").value;
    const role = document.getElementById("role").value;

    if (!name || !login || !password || !role) {
        alert("Все поля обязательны для заполнения.");
        return;
    }

    try {
        console.log("Добавляем сотрудника..."); // Отладочная информация

        // Проверяем роль
        if (![1, 2, 3].includes(parseInt(role))) {
            alert("Неверная роль. Допустимые значения: 1, 2, 3.");
            return;
        }

        // Отправляем POST-запрос на сервер
        const response = await fetch(`${API_URL}/user`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${token}`
            },
            body: JSON.stringify({
                name,
                login,
                password,
                group: role // Убедитесь, что поле "group" соответствует API
            })
        });

        console.log("Response status:", response.status); // Отладочная информация

        if (response.ok) {
            alert("Сотрудник успешно добавлен.");
            manageEmployees(); // Обновляем таблицу
            hideAddEmployeeForm(); // Скрываем форму
        } else {
            const errorData = await response.json();
            console.error("Error response:", errorData); // Отладочная информация
            alert(`Ошибка добавления сотрудника: ${errorData.error?.message || "Неизвестная ошибка"}`);
        }
    } catch (error) {
        console.error("Error during adding employee:", error); // Отладочная информация
        alert("Произошла ошибка при добавлении сотрудника.");
    }
}

// Функция для редактирования сотрудника
async function editEmployee(employeeId) {
    alert("Функция редактирования сотрудника еще не реализована.");
}

// Функция для удаления сотрудника
async function deleteEmployee(employeeId) {
    alert("Функция удаления сотрудника еще не реализована.");
}
// Функция для управления сменами
async function manageShifts() {
    const shiftsContainer = document.getElementById("shiftsContainer");
    const shiftsTableBody = document.getElementById("shiftsTableBody");

    // Очищаем таблицу
    shiftsTableBody.innerHTML = "";

    try {
        // Загружаем список смен
        const response = await fetch(`${API_URL}/work-shift`, {
            method: "GET",
            headers: {
                Authorization: `Bearer ${token}`
            }
        });

        if (response.ok) {
            const data = await response.json();
            const shifts = data.data || [];

            // Отображаем смены в таблице
            shifts.forEach(shift => {
                const row = document.createElement("tr");

                // ID
                const idCell = document.createElement("td");
                idCell.textContent = shift.id;
                row.appendChild(idCell);

                // Начало
                const startCell = document.createElement("td");
                startCell.textContent = shift.start;
                row.appendChild(startCell);

                // Конец
                const endCell = document.createElement("td");
                endCell.textContent = shift.end;
                row.appendChild(endCell);

                // Статус
                const statusCell = document.createElement("td");
                statusCell.textContent = shift.active ? "Активна" : "Закрыта";
                row.appendChild(statusCell);

                // Действия
                const actionsCell = document.createElement("td");
                const toggleButton = document.createElement("button");
                toggleButton.textContent = shift.active ? "Закрыть" : "Открыть";
                toggleButton.onclick = () => toggleShiftStatus(shift.id, !shift.active);
                actionsCell.appendChild(toggleButton);
                row.appendChild(actionsCell);

                shiftsTableBody.appendChild(row);
            });

            // Показываем контейнер с таблицей
            shiftsContainer.style.display = "block";
        } else {
            const errorData = await response.json();
            alert(`Ошибка загрузки смен: ${errorData.error.message}`);
        }
    } catch (error) {
        alert("Произошла ошибка при загрузке смен.");
    }
}
// Функция для изменения статуса смены
async function toggleShiftStatus(shiftId, newStatus) {
    try {
        const response = await fetch(`${API_URL}/work-shift/${shiftId}`, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${token}`
            },
            body: JSON.stringify({ active: newStatus })
        });

        if (response.ok) {
            alert(newStatus ? "Смена успешно открыта." : "Смена успешно закрыта.");
            manageShifts(); // Обновляем таблицу
        } else {
            const errorData = await response.json();
            alert(`Ошибка изменения статуса смены: ${errorData.error.message}`);
        }
    } catch (error) {
        alert("Произошла ошибка при изменении статуса смены.");
    }
}
// Функция для добавления смены
async function addShift() {
    const start = prompt("Введите начало смены (например, 2026-05-30 13:44):");
    const end = prompt("Введите конец смены (например, 2027-05-30 17:00):");

    if (!start || !end) return;

    try {
        const response = await fetch(`${API_URL}/work-shift/2/ord`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${token}`
            },
            body: JSON.stringify({ start, end })
        });

        if (response.ok) {
            alert("Смена успешно добавлена.");
        } else {
            const errorData = await response.json();
            alert(`Ошибка добавления смены: ${errorData.error.message}`);
        }
    } catch (error) {
        alert("Произошла ошибка при добавлении смены.");
    }
}

// Функция для добавления сотрудника на смену
async function addUserToShift() {
    const workShiftId = prompt("Введите ID смены:");
    const userId = prompt("Введите ID пользователя:");

    if (!workShiftId || !userId) return;

    try {
        const response = await fetch(`${API_URL}/work-shift/${workShiftId}/user`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${token}`
            },
            body: JSON.stringify({ user_id: userId })
        });

        if (response.ok) {
            alert("Сотрудник успешно добавлен на смену.");
        } else {
            const errorData = await response.json();
            alert(`Ошибка добавления сотрудника: ${errorData.error.message}`);
        }
    } catch (error) {
        alert("Произошла ошибка при добавлении сотрудника.");
    }
}
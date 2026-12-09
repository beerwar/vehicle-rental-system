const table = document.querySelector("#records");
const search = document.querySelector("#record-search");
const clear = document.querySelector("#record-clear");
const count = document.querySelector("#record-count");
const toolbar = document.querySelector("#record-tools");
const empty = document.querySelector("#no-matches");

if (table && search && clear && count && toolbar && empty) {
    const body = table.tBodies[0];
    const rows = [...body.rows];
    const headers = [...table.tHead.rows[0].cells];
    let column = -1;
    let ascending = true;

    toolbar.hidden = false;

    function filterRecords() {
        const query = search.value.trim().toLowerCase();
        let shown = 0;

        for (const row of rows) {
            const fields = [...row.cells].slice(0, -1);
            const text = fields.map(function (cell) {
                return cell.textContent;
            }).join(" ").toLowerCase();

            row.hidden = !text.includes(query);

            if (!row.hidden) {
                shown++;
            }
        }

        count.textContent = "Showing " + shown + " of " + rows.length + " records";
        empty.hidden = shown !== 0;
    }

    function sortRecords(index) {
        ascending = column === index ? !ascending : true;
        column = index;

        rows.sort(function (a, b) {
            const first = a.cells[index].textContent.trim();
            const second = b.cells[index].textContent.trim();
            const numeric = ["ID", "Quantity", "Fee", "Available Slots", "Shift Number"]
                .includes(headers[index].querySelector(".sort-button").firstChild.textContent.trim());
            const difference = numeric
                ? Number(first.replace(/,/g, "")) - Number(second.replace(/,/g, ""))
                : first.localeCompare(second, undefined, {
                    numeric: true,
                    sensitivity: "base"
                });

            return ascending ? difference : -difference;
        });

        for (const row of rows) {
            body.append(row);
        }

        for (const header of headers) {
            header.removeAttribute("aria-sort");
        }

        headers[index].setAttribute("aria-sort", ascending ? "ascending" : "descending");

        for (const header of headers) {
            const arrow = header.querySelector(".sort-arrow");

            if (arrow) {
                arrow.textContent = header === headers[index]
                    ? (ascending ? "\u2191" : "\u2193")
                    : "\u2195";
            }
        }

        filterRecords();
    }

    headers.slice(0, -1).forEach(function (header, index) {
        const label = header.textContent.trim();
        const button = document.createElement("button");
        const arrow = document.createElement("span");

        button.type = "button";
        button.className = "sort-button";
        button.textContent = label;
        arrow.className = "sort-arrow";
        arrow.setAttribute("aria-hidden", "true");
        arrow.textContent = "\u2195";
        button.append(arrow);
        button.addEventListener("click", function () {
            sortRecords(index);
        });

        header.replaceChildren(button);
    });

    search.addEventListener("input", filterRecords);
    clear.addEventListener("click", function () {
        search.value = "";
        filterRecords();
        search.focus();
    });

    filterRecords();
}

const rentalStart = document.querySelector("#rental_start");
const returnDate = document.querySelector("#return_date");
const dateHint = document.querySelector("#date-hint");

if (rentalStart && returnDate && dateHint) {
    function checkDates() {
        const invalid = rentalStart.value && returnDate.value &&
            returnDate.value <= rentalStart.value;

        returnDate.setCustomValidity(invalid
            ? "Return date must be later than the rental start date."
            : "");

        dateHint.textContent = invalid
            ? "Choose a return date after the start date."
            : "Use real calendar dates. The return date must be later.";
    }

    rentalStart.addEventListener("input", checkDates);
    returnDate.addEventListener("input", checkDates);
    checkDates();
}

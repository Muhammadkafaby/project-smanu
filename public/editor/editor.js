document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".custom-editor").forEach(function (container) {
        setupEditor(container);
    });
});

function setupEditor(container) {
    const toolbar = document.createElement("div");
    toolbar.classList.add("editor-toolbar");

    const buttons = [
        { cmd: "bold", icon: "<b>B</b>" },
        { cmd: "italic", icon: "<i>I</i>" },
        { cmd: "underline", icon: "<u>U</u>" },
        { cmd: "strikeThrough", icon: "<s>S</s>" },
        { cmd: "superscript", icon: "x<sup>2</sup>" },
        { cmd: "subscript", icon: "H<sub>2</sub>O" },
        { cmd: "formatBlock", arg: "h1", icon: "H1" },
        { cmd: "formatBlock", arg: "h2", icon: "H2" },
        { cmd: "formatBlock", arg: "p", icon: "P" },
        { cmd: "formatBlock", arg: "blockquote", icon: "❝" },
        { cmd: "insertUnorderedList", icon: "• List" },
        { cmd: "insertOrderedList", icon: "1. List" },
        { cmd: "justifyLeft", icon: "⯇" },
        { cmd: "justifyCenter", icon: "≡" },
        { cmd: "justifyRight", icon: "⯈" },
        { cmd: "createLink", icon: "🔗", prompt: "Masukkan URL:" },
        { cmd: "insertImage", icon: "🖼️", prompt: "URL Gambar:" },
        { cmd: "insertTable", icon: "▦" },
        { cmd: "formatBlock", arg: "pre", icon: "</>" },
    ];

    buttons.forEach(btn => {
        const button = document.createElement("button");
        button.type = "button";
        button.innerHTML = btn.icon;
        button.addEventListener("click", () => {
            if (btn.cmd === "createLink" || btn.cmd === "insertImage") {
                const url = prompt(btn.prompt);
                if (url) document.execCommand(btn.cmd, false, url);
            } else if (btn.cmd === "insertTable") {
                insertTable(container.querySelector(".editor-content"));
            } else if (btn.arg) {
                document.execCommand(btn.cmd, false, btn.arg);
            } else {
                document.execCommand(btn.cmd, false, null);
            }
        });
        toolbar.appendChild(button);
    });

    // Tombol Math
    const mathBtn = document.createElement("button");
    mathBtn.type = "button";
    mathBtn.textContent = "∑ Math";
    mathBtn.addEventListener("click", () => {
        const latex = prompt("Masukkan rumus LaTeX:", "\\( E = mc^2 \\)");
        if (latex) insertMath(container.querySelector(".editor-content"), latex);
    });
    toolbar.appendChild(mathBtn);

    // Tombol Fullscreen
    const fsBtn = document.createElement("button");
    fsBtn.type = "button";
    fsBtn.textContent = "⛶";
    fsBtn.addEventListener("click", () => {
        container.classList.toggle("editor-fullscreen");
    });
    toolbar.appendChild(fsBtn);

    const content = document.createElement("div");
    content.classList.add("editor-content");
    content.contentEditable = true;

    // Isi awal
    content.innerHTML = container.innerHTML;
    container.innerHTML = "";
    container.appendChild(toolbar);
    container.appendChild(content);
}

// Insert Math (LaTeX via MathJax)
function insertMath(editor, latex) {
    const span = document.createElement("span");
    span.innerHTML = latex;
    editor.appendChild(span);
    if (window.MathJax) MathJax.typesetPromise([span]);
}

// Insert Table sederhana
function insertTable(editor) {
    const rows = parseInt(prompt("Jumlah baris?", "2"), 10) || 2;
    const cols = parseInt(prompt("Jumlah kolom?", "2"), 10) || 2;
    let table = "<table border='1' style='border-collapse:collapse;'>";
    for (let i = 0; i < rows; i++) {
        table += "<tr>";
        for (let j = 0; j < cols; j++) {
            table += "<td>&nbsp;</td>";
        }
        table += "</tr>";
    }
    table += "</table>";
    document.execCommand("insertHTML", false, table);
}

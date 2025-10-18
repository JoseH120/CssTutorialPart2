<img src="../res/menu.png" alt="" class="imgMenu" id="show" onclick="hideSideTab()">
<h2>Transitions and Their Practical Examples - Part 2</h2>
<h3>Border highlight on input focus</h3>
<p>Example1:</p>
<div>
    <input type="text" class="input-highlight" placeholder="Focus on me!">
</div>
<h3>Modal boxes</h3>
<p>
    Modal boxes are commonly used in web design to display additional information, interactive forms, or alerts without
    navigating away from the current page. They serve to keep the user focused on a specific task or piece of content
    while temporarily overlaying or "modalizing" the rest of the page, ensuring a clean and attention-grabbing
    presentation of the modal content.
</p>
<p>
    Transition effects can be applied to modal boxes to make their appearance and disappearance more visually engaging
    and user-friendly
</p>
<p>Example2:</p>
<div>
    <label for="toggle-modal" class="modal-open-button">Open modal</label>

    <input type="checkbox" name="toggle-modal" id="toggle-modal" class="modal-state">

    <div class="modal-overlay">
        <div class="modal-box">
            <h2>Modal Title</h2>
            <p>This is a modal box. You can place your content here.</p>
            <label for="toggle-modal" class="modal-close-button">Close</label>
        </div>
    </div>
</div>
<p>Explanation</p>
<ul>
    <li>The <strong>.modal-state</strong> checkbox controls the visibility of the modal. It is hidden from view but
        remains functional.</li>
    <li>The <strong>.modal-overlay</strong> acts as a semi-transparent background that covers the entire screen. It's
        initially invisible (<strong>visibility:hidden</strong> and <strong>opacity: 0</strong>).</li>
    <li>When the checkbox is checked (<strong>.modal-state:checked + .modal-overlay</strong>), the modal overlay and box
        become visible and fade in smoothly</li>
    <li>The <strong>.modal-box</strong> contains the content of the modal. It uses a transition effect to slide down
        smoothly when the modal opens(<strong>transform: translateY(-50px)</strong> to <strong>transform:
            translateY(0)</strong>).</li>
    <li>The label elements with <strong>.modal-open-button</strong> and <strong>.modal-close-button</strong> classes act
        as buttons to open and close the modal by toggling the checkbox state. They are styled to look like buttons and
        have a hover effect to improve interactivity.</li>
</ul>
<h3>Slide in/out panels for hiddens menus</h3>
<p>Slide in/out panels are great for hidding and revealing content like side menus or information panels.</p>
<div>
    <label for="toggle-panel" class="toggle-label">☰</label>
    <input type="checkbox" id="toggle-panel" name="toggle-panel" class="toggle-input">
    <div class="side-panel">This is a side panel</div>
</div>
<p>Explanation.</p>
<ul>
    <li>A hidden checkbox (<strong>toggle-input</strong>) is used as the actual interactive element. When this checkbox
        is checked or unchecked, it will drive the state of the side panel.</li>
    <li>The <strong>label</strong> element (<strong>toggle-label</strong>) is associated with the checkbox by the
        <strong>for</strong> attribute. when you click on the label, it toggles the checkbox.
    </li>
    <li>The <strong>.toggle-input:checked + .side-panel</strong> selector applies styles to the
        <strong>.side-panel</strong> when the checkbox is checked (<strong>:checked</strong>). Specifically, it moves
        the side panel into view by setting <strong>transform:translateX(0)</strong>;
    </li>
    <li>The <strong>transition</strong> property in <strong>.side-panel</strong> ensures the sliding effect is smooth
    </li>
</ul>
<h3>Dropdown Menu With Smooth Transition</h3>
<p>
    Enhancing dropdown menus with smooth transitions can significantly improve the visual hierarchy and interactivity of
    your navigation, making it more engagin and intuitive
</p>
<div class="dropdown">
    <button class="dropbtn">Dropdown</button>
    <div class="dropdown-content">
        <a href="#">Link 1</a><a href="#">Link 2</a><a href="#">Link 3</a>
    </div>
</div>

<h3>Accordion for FAQs or Content Sections</h3>
<p>An accordion effect allows users to click to reveal or hide content, perfect for FAQ sections or to manage content
    display in a compact form.</p>
<p>Example</p>
<div class="accordion">
    <button class="accordion-header">Section 1</button>
    <div class="accordion-content">
        <p>This is the content for Section 1</p>
    </div>
</div>
<div class="accordion">
    <button class="accordion-header">Section 2</button>
    <div class="accordion-content">
        <p>This is the content for Section 2</p>
    </div>
</div>
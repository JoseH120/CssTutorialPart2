<img src="../res/menu.png" alt="" class="imgMenu" id="show" onclick="hideSideTab()">
<h2>Creating Simple CSS Animations - Part 2</h2>
<p>We'll explore the following three types of animations: bouncing, scaling, and text typing</p>
<h3>Bouncing Animation</h3>
<p>You need to define the animation using CSS</p>
<ul>
    <li>define keyframes for bouncing - use the <strong>@keyframes</strong> rule to define the bounce effect. Name the
        animation and specify the vertical movement using <strong>transform: translateY()</strong></li>
    <li>Apply the animation to the element - use the <strong>.bouncing-element</strong> class to apply the animation,
        specifying the duration, timing function, and iteration count</li>
</ul>
<h4>Example bouncing animation</h4>
<div class="bouncing-element">Bounce!</div>
<h3>Scaling Animations</h3>
<p>Scaling animations provide an excellent way to emphasize or indicate interaction, commonly used in hover effects,
    modals, or to highlight important content</p>
<p>Creating a scaling animation involves <strong>defining keyframes for the scale transformation</strong> and applying
    the animation to an HTML element to make it grow and shrink, creating a pulsating effect</p>
<h4>Example scaling animation</h4>
<div class="scaling-element">Scale!</div>
<h3>Text Typing Animations</h3>
<p>Text typing animations mimic the effect of text being typed out one character at a time, offering an engaging and
    dynamic user experience. This animation style is particularly effective for drawing attention to specific messages
    or creating a unique storyteling element on your web pages.</p>
<p>Creating a text typing animation involves <strong>defining keyframes for the width of an element</strong> and
    applying the animation to simulate the effect of text being typed out character by character.</p>
<p>First, you need to create an HTML element to which you'll apply the text typing effect. For example a
    <strong>&lt;div&gt;</strong> with the class <strong>typing-text</strong>:
</p>
<h4>Example typing animation</h4>
<div class="typing-text">This is a typing animation.</div>
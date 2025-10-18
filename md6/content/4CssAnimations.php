<img src="../res/menu.png" alt="" class="imgMenu" id="show" onclick="hideSideTab()">
<h2>CSS Animations</h2>
<h3>Understanding the animation property</h3>
<p>The <strong>animation</strong> property is a shorthand that can include the following individual properties, each
    serving a specific function in controlling animations:</p>
<ul>
    <li><strong>Duration</strong>, which defines how long an animation takes to complete one cycle</li>
    <li><strong>Timing function</strong>,which determines the animation's pace (e.g ease, linear).</li>
    <li><strong>Delay</strong>, which sets a waiting time before the animation starts</li>
    <li><strong>Iteration Count</strong>, which specifies how many times an animation repeats</li>
    <li><strong>Direction</strong>, which controls the direction of the animation cycle (e.g., normal, reverse).</li>
</ul>
<pre>
    animation: [name] [duration] [timing-function] [delay] [iteration-count] [direction] [fill-mode] [play-state]
</pre>
<p>Let's take a closer look at each of these properties</p>
<h3>Duration</h3>
<p>common values: <strong>Time values</strong>, typically in seconds (e.g. 2s) or milliseconds (e.g., 500ms)</p>
<h3>Timing Function</h3>
<p>common values: </p>
<ul>
    <li><strong>linear</strong> - the animation maintains a constant speed from start to end</li>
    <li><strong>ease</strong> - starts slow, accelerates in the middle, and then slows down towards to end.</li>
    <li><strong>ease-in</strong> - starts slow and accelerates gradually</li>
    <li><strong>ease-out</strong> - starts fast and decelerates gradually</li>
    <li><strong>ease-in-out</strong> - combines <strong>ease-in</strong> and <strong>ease-out</strong>, starting and
        ending slow with acceleration in the middle.</li>
</ul>
<h3>Delay</h3>
<p>Common values: <strong>time values</strong>, similar to duration(e.g, 1s for a 1 - second delay)</p>
<h3>Iteration Count</h3>
<p>Common Values:</p>
<ul>
    <li>A number ( e.g. 3 for three times )</li>
    <li><strong>infinite</strong> - repeats the animation indefinitely</li>
</ul>
<h3>Direction</h3>
<p>Common values:</p>
<ul>
    <li><strong>normal</strong> - the animations plays forward each time</li>
    <li><strong>reverse</strong> - the animation plays backward each time.</li>
    <li><strong>alternate</strong> - the animation direction alternates between forward and backward with each
        interation.</li>
    <li><strong>alternate-reverse</strong> - similar to <strong>alternate</strong>, but starts with the reverse
        direction.</li>
</ul>
<h2>KeyFrames</h2>
<p>The <strong>@keyframes</strong> rule allows you to <strong>define the behavior and appearance of an animation at
        various stages.</strong> Each keyframe tells the browser what styles the element should have at a certain time
    during the animation. </p>
<p>Let's have a look at its syntax:</p>
<pre>
@keyframe animationName{
    0% { /** Starting styles at the start of the animation */ }
    /** Intermediate styles at various stages (optional) */
    100% { /** Ending styles at the end of the animation */}
}
</pre>
<p>Look at the example below:</p>
<div>
    <div id="animation1"></div>
</div>
<img src="../res/menu.png" alt="" class="imgMenu" id="show" onclick="hideSideTab()">
<h2>Introduction to CSS Transitions</h2>
<p>A trasition happens in three main steps</p>
<ul>
    <li><strong>Start State</strong> - the initial state of the element before the transition begins.</li>
    <li><strong>End State</strong> - the final state of the element after the transition complete</li>
    <li><strong>Interpolation</strong> - the browser calculates the intermediate states between the start and end
        states, rendering transition of properties smoothly over the specified duration.</li>
</ul>
<p>For a transition to take place, you need</p>
<ul>
    <li><strong>Properties to transition</strong> - define which CSS properties you want to transition. Not all
        properties are animatable, but comomon ones include
        <strong><em>opacity</em></strong>, <strong><em>color</em></strong>, <strong><em>background-color</em></strong>
        and <strong><em>transform</em></strong>
    </li>
    <li><strong>Duration</strong> - specify how long the transition should take from start to end.</li>
    <li><strong>Trigger</strong> - determine what action or event will start the transition, such as a pseudo-class like
        <strong><em>:hover</em></strong>
    </li>
</ul>
<h2>Basic Syntax</h2>
<p>The basic syntax for a CSS transition involves the <strong><em>transition</em></strong> property and can include up
    to four transition-related</p>
<pre>.element{
    transition: [property] [duration] [timing-function] [delay]
}
</pre>
<p>Let's have a closer look at each of these components.</p>
<ul>
    <li><strong>Property</strong> - The CSS Property you want to animate (e.g., color)</li>
    <li><strong>Duration</strong> - How long the transition takes, defined in seconds (s) or milliseconds(ms) e.g (2s)
    </li>
    <li><strong>Timing - Function</strong> - How the transition progresses over its duration, defined by functions like
        <strong><em>ease</em></strong>, <strong><em>linear</em></strong>, <strong><em>ease-in</em></strong>,
        <strong><em>ease-out</em></strong>, <strong><em>ease-in-out</em></strong>, or a
        <strong><em>cubic-bezier</em></strong>
    </li>
    <li><strong>Delay</strong> - The time to wait before starting the transition, defined in seconds (s) or
        millisecond(ms)</li>
</ul>
<h2>Transition-Related Properties and Their Common Values</h2>
<p>As you already know, CSS transition consist of several components, each of which can be defined using specific
    properties: <strong><em>transition-property</em></strong>, <strong><em>transition-duration</em></strong>,
    <strong><em>trasition-timing-function</em></strong>, and <strong><em>transition-delay</em></strong>
</p>
<h2>Transition-property</h2>
<p>
    The <strong><em>transition-property</em></strong> property <strong>specifies the name of the CSS property to which
        the transition effect is applied.</strong> You can apply a transition to any animatable CSS property
</p>
<p>
    Common values include:
</p>
<ul>
    <li><strong>all</strong> - applies the transition to all animatable properties</li>
    <li><strong>[property-name]</strong> - applies the transition to a specific property (e.g.,
        <strong><em>opacity</em></strong>, <strong><em>transform</em></strong>, <strong><em>color</em></strong>,
        <strong><em>background-color</em></strong>)
    </li>
</ul>
<h2>Trasition-duration</h2>
<p>
    The <strong>transition-duration</strong> property specifies the duration over which the trasition occurs. It defines
    how long the transition takes the initial state to the final state.
</p>
<p>example</p>
<pre>
.element{
    transition-duration: 2s; /* The transition lasts 2 seconds */
}
</pre>
<h2>Transition-timing-function</h2>
<p>
    The <strong>transition-timing-function</strong> property describes how the intermediate values of the transition are
    calculated, influencing the acceleration and the overall feel of the transition.
</p>
<p>Common values include</p>
<ul>
    <li><strong>linear</strong> - The transition occurs at a constant speed.</li>
    <li><strong>ease</strong> - starts slow, accelerates in the middle, and then slows down at the end</li>
    <li><strong>ease-in</strong> - starts slow and then accelerates</li>
    <li><strong>ease-out</strong> - starts fast and then decelerates</li>
    <li><strong>ease-in-out</strong> - starts slow, accelerates, then decelerates </li>
    <li><strong>cubic-bezier(n,n,n,n)</strong> - defines a custom cubic bezier curve for the transition's speed curve.
    </li>
</ul>
<pre>
.element{
    transition-timing-function : ease-in-out;
}
</pre>
<h2>Transition-delay</h2>
<p>
    The <strong>transition-delay</strong> property <strong>defines the waiting time before the transition effect
        starts.</strong>. This delay can be used to stagger the transitions of multiple elements
</p>
<p>
    Commonly delay values can be defined in seconds (s) or milliseconds (ms), such as <strong>0.5s</strong> or
    <strong>300ms</strong>
</p>
<pre>
.element{
    transition-delay: 0.5s;
}
</pre>
<h2>Combining transition properties</h2>
<p>
    As you learned at the beginning of this section - instead of setting each property individually, you can use the
    shorthand <strong><em>transition</em></strong> property to define all transition-related properties at once.
</p>
<pre>
.element{
    transition> background-color 0.5s ease-in-out 0.2s;
}
</pre>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>BatchBridge</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Inter',sans-serif;
    background:#050816;
    color:white;
    overflow-x:hidden;
}

body::before{
    content:"";
    position:fixed;
    width:900px;
    height:900px;
    background:radial-gradient(circle,#2563eb35,transparent 70%);
    top:-350px;
    left:50%;
    transform:translateX(-50%);
    z-index:-1;
}

.container{
    width:90%;
    max-width:1300px;
    margin:auto;
}

nav{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:30px 0;
}

.logo{
    font-size:34px;
    font-weight:800;
    background:linear-gradient(to right,#60a5fa,#22d3ee);
    -webkit-background-clip:text;
    color:transparent;
}

.student{
    text-align:right;
    color:#94a3b8;
    font-size:14px;
}

.hero{
    min-height:80vh;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
}

.badge{
    padding:10px 18px;
    border:1px solid rgba(255,255,255,0.08);
    border-radius:999px;
    background:rgba(255,255,255,0.03);
    color:#94a3b8;
    margin-bottom:30px;
}

.hero h1{
    font-size:90px;
    line-height:1;
    max-width:1000px;
    font-weight:800;
}

.gradient{
    background:linear-gradient(to right,#60a5fa,#22d3ee);
    -webkit-background-clip:text;
    color:transparent;
}

.hero p{
    margin-top:30px;
    max-width:850px;
    font-size:22px;
    color:#94a3b8;
    line-height:1.8;
}

.search-box{
    margin-top:40px;
}

.search-box input{
    width:650px;
    max-width:90%;
    padding:18px;
    border:none;
    border-radius:16px;
    font-size:16px;
    background:#111827;
    color:white;
}

.problem{
    padding:100px 0;
}

.section-title{
    font-size:48px;
    margin-bottom:15px;
}

.section-sub{
    color:#94a3b8;
    max-width:800px;
    line-height:1.8;
    margin-bottom:50px;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;
}

.card{
    background:rgba(255,255,255,0.03);
    border:1px solid rgba(255,255,255,0.08);
    border-radius:24px;
    padding:30px;
    transition:.3s;
}

.card:hover{
    transform:translateY(-8px);
    border-color:#3b82f6;
}

.card h3{
    margin-bottom:15px;
}

.card p{
    color:#94a3b8;
    line-height:1.8;
}

.featured{
    padding:100px 0;
}

.insight{
    background:rgba(255,255,255,0.03);
    border:1px solid rgba(255,255,255,0.08);
    border-radius:24px;
    padding:35px;
    margin-bottom:25px;
}

.category{
    display:inline-block;
    color:#38bdf8;
    margin-bottom:15px;
    font-size:14px;
}

.insight h3{
    margin-bottom:15px;
    font-size:28px;
}

.insight p{
    color:#94a3b8;
    line-height:1.9;
}

.author{
    margin-top:20px;
    color:white;
    font-weight:600;
}

footer{
    text-align:center;
    padding:60px 20px;
    border-top:1px solid rgba(255,255,255,0.08);
    color:#64748b;
}

@media(max-width:768px){

.hero h1{
    font-size:55px;
}

.section-title{
    font-size:36px;
}

}

</style>

</head>
<body>

<div class="container">

<nav>

<div class="logo">
BatchBridge
</div>

<div class="student">
<b>Vishakha Talele</b><br>
Roll No: 5024163
</div>

</nav>

<section class="hero">

<div class="badge">
Laravel • MySQL • MVC Architecture
</div>

<h1>
Knowledge Shouldn't
<span class="gradient">Graduate.</span>
</h1>

<p>
Every year, valuable experiences from hackathons, projects,
internships, leadership roles, and academic journeys disappear
when students graduate. BatchBridge preserves that knowledge
and passes it forward to future batches.
</p>

<form method="GET" action="/" class="search-box">

<input
type="text"
name="search"
placeholder="Search hackathons, projects, internships..."
value="{{ request('search') }}"
>

</form>

</section>

<section class="problem">

<h2 class="section-title">
What Usually Gets Lost?
</h2>

<p class="section-sub">
Students often spend months rediscovering information that already
exists. BatchBridge creates a central place where experiences,
lessons, and opportunities can be preserved and shared.
</p>

<div class="grid">

<div class="card">
<h3>🏆 Hackathon Experiences</h3>
<p>
Winning strategies, pitching techniques, team formation,
mistakes made, and lessons learned.
</p>
</div>

<div class="card">
<h3>🚀 Project Knowledge</h3>
<p>
Architecture decisions, implementation challenges,
technology choices, and deployment insights.
</p>
</div>

<div class="card">
<h3>💼 Internship Insights</h3>
<p>
Resume improvements, application strategies,
interview experiences, and career advice.
</p>
</div>

<div class="card">
<h3>🎯 Placement Preparation</h3>
<p>
DSA roadmaps, interview preparation,
learning resources, and placement journeys.
</p>
</div>

</div>

</section>

<section class="featured">

<h2 class="section-title">
Featured Knowledge
</h2>

@forelse($insights as $insight)

<div class="insight">

<div class="category">
{{ $insight->category }}
</div>

<h3>
{{ $insight->title }}
</h3>

<p>
{{ $insight->content }}
</p>

<div class="author">
{{ $insight->author }}
</div>

</div>

@empty

<div class="insight">

<h3>No Insights Found</h3>

<p>
Start contributing knowledge to BatchBridge.
</p>

</div>

@endforelse

</section>

<footer>
BatchBridge • Knowledge Passed Forward • Built with Laravel
</footer>

</div>

</body>
</html>
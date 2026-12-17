import { useEffect, useState } from "react";
import { ArrowUpRight, Menu, X, Target, BarChart3, Search, Layers3, Sparkles, CheckCircle2, ChevronDown, Globe2, Mail, Phone, Instagram, Linkedin, Facebook, LogIn, LayoutDashboard } from "lucide-react";
import { supabase, supabaseConfigured, inquiryEndpoint } from "./lib/supabase";
import ClientPortal from "./ClientPortal.jsx";
import ThreeBackdrop from "./ThreeBackdrop.jsx";

const services = [
  { icon: Target, title: "Paid Media", text: "Campaign strategy and management built around measurable business goals.", tags: ["Meta Ads", "Google Ads", "TikTok Ads", "LinkedIn Ads", "YouTube Ads"] },
  { icon: Layers3, title: "Organic & Content", text: "Build a consistent digital presence that earns attention and trust.", tags: ["Social Media", "SEO", "Content Marketing", "Email Marketing", "Ad Creatives"] },
  { icon: BarChart3, title: "Measurement & Growth", text: "Understand what is working, improve conversion and make smarter decisions.", tags: ["Analytics", "Lead Generation", "E-commerce", "Tracking", "Automation"] },
  { icon: Search, title: "Strategy & Consultation", text: "A clear marketing direction shaped around your audience and market.", tags: ["Digital Strategy", "Market Research", "Growth Planning"] }
];
const steps = ["Discovery", "Strategy", "Planning", "Execution", "Reporting", "Optimization"];
const platforms = ["Meta", "Google", "TikTok", "LinkedIn", "YouTube", "Other"];

function Brand() { return <a className="brand" href="#home"><span className="brand-mark">A<span>.</span></span><span>AdCrafting<span className="brand-accent">Verse</span></span></a>; }

function AuthPanel({ onClose }) {
  const [mode, setMode] = useState("login");
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [busy, setBusy] = useState(false);
  const [message, setMessage] = useState("");
  async function submit(e) {
    e.preventDefault();
    if (!supabaseConfigured) { setMessage("Account access is not configured yet. Please try again later."); return; }
    setBusy(true); setMessage("");
    const result = mode === "login"
      ? await supabase.auth.signInWithPassword({ email, password })
      : await supabase.auth.signUp({ email, password });
    setBusy(false);
    setMessage(result.error ? result.error.message : mode === "login" ? "Signed in successfully." : "Account request received. Check your email if confirmation is enabled.");
  }
  return <div className="modal-backdrop" onMouseDown={e => e.target === e.currentTarget && onClose()}><section className="auth-panel"><button className="icon-btn modal-close" onClick={onClose} aria-label="Close"><X /></button><span className="eyebrow">CLIENT PORTAL</span><h2>{mode === "login" ? "Welcome back." : "Create your account."}</h2><p>Access your project updates and client workspace.</p><form onSubmit={submit}><label>Email address<input type="email" required value={email} onChange={e => setEmail(e.target.value)} placeholder="you@company.com" /></label><label>Password<input type="password" minLength="6" required value={password} onChange={e => setPassword(e.target.value)} placeholder="At least 6 characters" /></label><button className="btn btn-primary full" disabled={busy}>{busy ? "Please wait..." : mode === "login" ? "Sign in" : "Create account"} <ArrowUpRight size={17}/></button></form>{message && <p className="form-message">{message}</p>}<button className="text-btn" onClick={() => {setMode(mode === "login" ? "signup" : "login");setMessage("");}}>{mode === "login" ? "New here? Create an account" : "Already registered? Sign in"}</button></section></div>;
}

function InquiryForm() {
  const [status, setStatus] = useState("");
  const [busy, setBusy] = useState(false);
  async function submit(e) {
    e.preventDefault();
    const form = e.currentTarget;
    const data = new FormData(form);
    const payload = Object.fromEntries(data.entries());
    payload.preferred_platforms = data.getAll("preferred_platforms");
    payload.creative_required = data.get("creative_required") === "yes";
    payload.fax_number = payload.fax_number || "";
    if (payload.fax_number) { setStatus("Unable to submit this request."); return; }
    const siteKey = import.meta.env.VITE_TURNSTILE_SITE_KEY;
    if (!siteKey) { setStatus("The inquiry form is being configured. Please contact us by email for now."); return; }
    setBusy(true); setStatus("");
    try {
      const response = await fetch(inquiryEndpoint, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(payload) });
      const result = await response.json().catch(() => ({}));
      if (!response.ok) throw new Error(result.error || result.message || "Submission could not be completed.");
      setStatus("Your inquiry has been received. We will review it and get back to you.");
      form.reset();
    } catch (err) { setStatus(err.message || "Something went wrong. Please try again."); }
    finally { setBusy(false); }
  }
  return <form className="inquiry-form" onSubmit={submit}>
    <div className="form-grid"><label>Full name *<input name="full_name" required placeholder="Your name" /></label><label>Work email *<input name="email" type="email" required placeholder="you@company.com" /></label><label>Phone / WhatsApp<input name="phone" placeholder="+92 ..." /></label><label>Country *<input name="country" required placeholder="Your country" /></label><label>Company name<input name="company_name" placeholder="Business name" /></label><label>Website<input name="website" type="url" placeholder="https://" /></label><label>Service required *<select name="service_slug" required defaultValue=""><option value="" disabled>Select a service</option><option value="meta-ads">Meta Ads</option><option value="google-ads">Google Ads</option><option value="tiktok-ads">TikTok Ads</option><option value="linkedin-ads">LinkedIn Ads</option><option value="youtube-ads">YouTube Ads</option><option value="social-media-management">Social Media Management</option><option value="seo">SEO</option><option value="content-marketing">Content Marketing</option><option value="ad-creatives">Ad Creatives</option><option value="email-marketing">Email Marketing</option><option value="ecommerce-marketing">E-commerce Marketing</option><option value="analytics-tracking">Analytics & Tracking</option><option value="lead-generation">Lead Generation</option><option value="marketing-automation">Marketing Automation</option><option value="digital-strategy">Digital Strategy</option></select></label><label>Target country<input name="target_country" placeholder="Where do you want to reach customers?" /></label></div>
    <label>Tell us about your project *<textarea name="project_brief" required rows="4" placeholder="Your goals, audience, challenges and timeline..." /></label>
    <fieldset><legend>Platforms you are interested in</legend><div className="check-grid">{platforms.map(p => <label className="check-label" key={p}><input type="checkbox" name="preferred_platforms" value={p} />{p}</label>)}</div></fieldset>
    <label>Do you need creative production?<select name="creative_required" defaultValue="no"><option value="no">Not required</option><option value="yes">Yes, I need creatives</option></select></label>
    <label>Preferred contact method<select name="contact_preference" defaultValue="email"><option value="email">Email</option><option value="phone">Phone / WhatsApp</option></select></label>
    <input className="hp-field" name="fax_number" tabIndex="-1" autoComplete="off" aria-hidden="true" />
    <p className="privacy-note">Submitting this form allows our team to contact you about this project. Please do not include passwords or sensitive financial information.</p>
    <button className="btn btn-primary" disabled={busy}>{busy ? "Submitting..." : "Send project inquiry"} <ArrowUpRight size={17}/></button>
    {status && <p className="form-message" role="status">{status}</p>}
  </form>;
}

export default function App() {
  const [authOpen, setAuthOpen] = useState(false);
  const [menuOpen, setMenuOpen] = useState(false);
  const [session, setSession] = useState(null);
  useEffect(() => {
    if (!supabase) return;
    supabase.auth.getSession().then(({data}) => setSession(data.session));
    const { data: listener } = supabase.auth.onAuthStateChange((_event, next) => setSession(next));
    return () => listener.subscription.unsubscribe();
  }, []);
  async function signOut() { if (supabase) await supabase.auth.signOut(); }
  const nav = <><a href="#home" onClick={() => setMenuOpen(false)}>Home</a><a href="#services" onClick={() => setMenuOpen(false)}>Services</a><a href="#process" onClick={() => setMenuOpen(false)}>Our process</a><a href="#about" onClick={() => setMenuOpen(false)}>About</a><a href="#contact" onClick={() => setMenuOpen(false)}>Contact</a></>;
  return <div className="site-shell">
    <header className="site-header"><div className="container nav-wrap"><Brand/><nav className={menuOpen ? "main-nav open" : "main-nav"}>{nav}</nav><div className="nav-actions">{session ? <><a className="login-link" href="#portal"><LayoutDashboard size={16}/> My account</a><button className="btn btn-outline nav-cta" onClick={signOut}>Sign out</button></> : <button className="login-link" onClick={() => setAuthOpen(true)}><LogIn size={16}/> Login</button>}<a className="btn btn-primary nav-cta" href="#contact">Start a project <ArrowUpRight size={16}/></a></div><button className="icon-btn mobile-menu" onClick={() => setMenuOpen(!menuOpen)} aria-label="Toggle navigation">{menuOpen ? <X/> : <Menu/>}</button></div></header>
    <main>
      {session && <ClientPortal session={session}/>}
      <section className="hero section" id="home"><div className="hero-glow glow-one"/><div className="hero-glow glow-two"/><div className="container hero-grid"><div className="hero-copy"><span className="eyebrow"><span className="eyebrow-dot"/> DIGITAL GROWTH, BUILT WITH INTENTION</span><h1>Make your next move <span className="gradient-text">count.</span></h1><p className="hero-lead">We bring strategy, creativity and performance together to help ambitious businesses grow in a digital-first world.</p><div className="hero-buttons"><a className="btn btn-primary" href="#contact">Let's talk growth <ArrowUpRight size={18}/></a><a className="btn btn-ghost" href="#services">Explore our services <span>↘</span></a></div><div className="hero-proof"><div className="proof-avatars"><span>A</span><span>C</span><span>V</span></div><p><strong>Built around your goals</strong><br/>Clear strategy. Thoughtful execution.</p></div></div><div className="hero-art"><ThreeBackdrop/><div className="orbit orbit-a"/><div className="orbit orbit-b"/><div className="dashboard-card"><div className="dash-top"><span className="dash-dot"/><span className="dash-dot"/><span className="dash-dot"/><span className="dash-label">GROWTH OVERVIEW</span></div><div className="dash-title">Your next chapter starts here.</div><div className="dash-chart"><div className="chart-bars"><i/><i/><i/><i/><i/><i/><i/><i/><i/></div><svg viewBox="0 0 420 120" preserveAspectRatio="none" aria-label="Illustrative growth curve"><path d="M0 105 C45 95 55 82 95 90 S145 50 190 65 S250 42 280 48 S345 5 420 10" fill="none" stroke="#b7f36b" strokeWidth="3" strokeLinecap="round"/><path d="M0 105 C45 95 55 82 95 90 S145 50 190 65 S250 42 280 48 S345 5 420 10 L420 120 L0 120Z" fill="url(#area)" opacity=".22"/><defs><linearGradient id="area" x1="0" x2="0" y1="0" y2="1"><stop stopColor="#b7f36b"/><stop offset="1" stopColor="#b7f36b" stopOpacity="0"/></linearGradient></defs></svg></div><div className="dash-bottom"><span>STRATEGY</span><span>CREATIVITY</span><span>PERFORMANCE</span></div></div><div className="float-card float-top"><Sparkles size={17}/><span>Ideas into impact</span></div><div className="float-card float-bottom"><span className="float-icon"><CheckCircle2 size={18}/></span><span>Made for meaningful growth</span></div><div className="hero-orb"><span>ACV</span></div></div></div><div className="container hero-bottom"><span>ONE CONNECTED APPROACH</span><div><span>Strategy</span><b>·</b><span>Creative</span><b>·</b><span>Performance</span><b>·</b><span>Growth</span></div></div></section>
      <section className="intro-strip"><div className="container intro-inner"><p>GOOD MARKETING ISN'T MORE NOISE.</p><h2>It's the right message, reaching the right people, at the right moment.</h2><span className="intro-line"/></div></section>
      <section className="section services-section" id="services"><div className="container"><div className="section-heading"><div><span className="eyebrow">WHAT WE DO</span><h2>Everything works <span className="gradient-text">better together.</span></h2></div><p>From first impression to lasting customer relationships, we connect the pieces of your digital marketing.</p></div><div className="service-grid">{services.map(({icon:Icon,title,text,tags},i)=><article className="service-card" key={title}><div className="service-card-top"><span className="service-icon"><Icon size={23}/></span><span className="service-number">0{i+1}</span></div><h3>{title}</h3><p>{text}</p><div className="tag-list">{tags.map(t=><span key={t}>{t}</span>)}</div><a href="#contact" className="card-link">Discuss this service <ArrowUpRight size={16}/></a></article>)}</div></div></section>
      <section className="section approach-section"><div className="container approach-grid"><div className="approach-visual"><div className="approach-ring ring-one"/><div className="approach-ring ring-two"/><div className="approach-core"><span>ACV</span><small>ONE CLEAR<br/>DIRECTION</small></div><div className="approach-chip chip-one">Strategy first</div><div className="approach-chip chip-two">Built to measure</div><div className="approach-chip chip-three">Always improving</div></div><div className="approach-copy"><span className="eyebrow">THE WAY WE THINK</span><h2>Less guesswork.<br/><span className="gradient-text">More direction.</span></h2><p>Good results start with understanding the business behind the brief. We take time to learn your goals, audience and market before shaping a plan that makes sense.</p><ul className="benefit-list"><li><CheckCircle2/> A strategy connected to real business objectives</li><li><CheckCircle2/> Clear communication and practical reporting</li><li><CheckCircle2/> Decisions guided by data, not assumptions</li><li><CheckCircle2/> Continuous learning and optimization</li></ul><a className="btn btn-outline" href="#about">Get to know us <ArrowUpRight size={17}/></a></div></div></section>
      <section className="section process-section" id="process"><div className="container"><div className="section-heading centered"><span className="eyebrow">A CLEAR PATH FORWARD</span><h2>From first conversation <span className="gradient-text">to real progress.</span></h2><p>A thoughtful process keeps every part of the work moving in the same direction.</p></div><div className="process-grid">{steps.map((s,i)=><div className="process-step" key={s}><span className="step-num">0{i+1}</span><span className="step-line"/><h3>{s}</h3><p>{["We learn about your business, audience and current challenges.","We define priorities, channels and a direction for growth.","We turn the strategy into a focused, actionable roadmap.","We put the plan into action with care and consistency.","We share meaningful updates and explain what the data says.","We use insights to refine the work and improve over time."][i]}</p></div>)}</div></div></section>
      <section className="section about-section" id="about"><div className="container about-grid"><div><span className="eyebrow">ABOUT ADCRAFTINGVERSE</span><h2>A marketing partner for your <span className="gradient-text">next stage.</span></h2></div><div className="about-copy"><p>AdCraftingVerse is a digital marketing agency built to help businesses make smarter, more confident moves online. We bring paid advertising, content, search and measurement into one connected approach.</p><p>Our focus is simple: understand the goal, do thoughtful work, communicate clearly and keep improving. Every engagement starts with your needs — not a one-size-fits-all package.</p><div className="about-note"><Globe2/><span>Working with businesses across markets and time zones.</span></div></div></div></section>
      <section className="section contact-section" id="contact"><div className="container contact-grid"><div className="contact-copy"><span className="eyebrow">HAVE A PROJECT IN MIND?</span><h2>Let's make something <span className="gradient-text">move.</span></h2><p>Tell us where you want to go. We'll review your brief and discuss a practical way forward.</p><div className="contact-detail"><span><Mail size={18}/></span><div><small>EMAIL</small><a href="mailto:hello@adcraftingverse.com">hello@adcraftingverse.com</a></div></div><div className="contact-detail"><span><Globe2 size={18}/></span><div><small>AVAILABILITY</small><p>Remote collaboration · Worldwide</p></div></div><div className="custom-pricing"><span>PROJECT-BASED PRICING</span><p>Every business has different goals. We prepare a custom quotation after understanding your requirements. No fixed packages or subscriptions.</p></div></div><div className="contact-form-wrap"><div className="form-heading"><span>START A CONVERSATION</span><h3>Tell us about your project.</h3><p>Fields marked * are required.</p></div><InquiryForm/></div></div></section>
      <section className="section final-cta"><div className="container final-cta-inner"><div><span className="eyebrow">YOUR NEXT MOVE STARTS HERE</span><h2>Ready to grow with purpose?</h2></div><a className="btn btn-primary" href="#contact">Start a project <ArrowUpRight size={18}/></a></div></section>
    </main>
    <footer className="site-footer"><div className="container footer-main"><div className="footer-brand"><Brand/><p>Strategy, creativity and performance — connected for meaningful digital growth.</p><div className="social-links"><a href="#contact" aria-label="Instagram"><Instagram/></a><a href="#contact" aria-label="LinkedIn"><Linkedin/></a><a href="#contact" aria-label="Facebook"><Facebook/></a></div></div><div className="footer-col"><h4>EXPLORE</h4><a href="#home">Home</a><a href="#services">Services</a><a href="#process">Our process</a><a href="#about">About us</a></div><div className="footer-col"><h4>GET STARTED</h4><a href="#contact">Start a project</a><button onClick={() => setAuthOpen(true)}>Client login</button><a href="mailto:hello@adcraftingverse.com">Email us</a></div><div className="footer-col"><h4>OUR APPROACH</h4><span>Strategy-led</span><span>Transparent</span><span>Data-informed</span><span>Always improving</span></div></div><div className="container footer-bottom"><span>© {new Date().getFullYear()} AdCraftingVerse. All rights reserved.</span><span>Built around your business goals.</span></div></footer>
    {authOpen && <AuthPanel onClose={() => setAuthOpen(false)}/>}
  </div>;
}

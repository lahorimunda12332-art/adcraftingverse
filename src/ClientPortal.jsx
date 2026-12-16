import { useEffect, useState } from "react";
import { supabase } from "./lib/supabase";
import { LayoutDashboard, FolderKanban, FileText, CreditCard, Bell, RefreshCw, LogOut } from "lucide-react";

const money = (amount, currency) => new Intl.NumberFormat("en-US", { style: "currency", currency: currency || "USD", maximumFractionDigits: 2 }).format(Number(amount || 0));
const date = value => value ? new Date(value).toLocaleDateString() : "—";

export default function ClientPortal({ session }) {
  const [role, setRole] = useState("client");
  const [profile, setProfile] = useState(null);
  const [requests, setRequests] = useState([]);
  const [quotes, setQuotes] = useState([]);
  const [projects, setProjects] = useState([]);
  const [payments, setPayments] = useState([]);
  const [notifications, setNotifications] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  async function load() {
    if (!session?.user || !supabase) return;
    setLoading(true); setError("");
    try {
      const userId = session.user.id;
      const { data: p, error: pe } = await supabase.from("profiles").select("id,full_name,role").eq("id", userId).single();
      if (pe) throw pe;
      setProfile(p); setRole(p.role || "client");
      if (p.role === "admin") {
        const [rq, cl, qt, pr, py] = await Promise.all([
          supabase.from("service_requests").select("id,client_id,service_name,project_brief,status,created_at").order("created_at", { ascending: false }).limit(50),
          supabase.from("clients").select("id,full_name,email,company_name"),
          supabase.from("quotations").select("id,request_id,amount,currency,status,created_at").order("created_at", { ascending: false }).limit(50),
          supabase.from("projects").select("id,request_id,project_name,status,created_at").order("created_at", { ascending: false }).limit(50),
          supabase.from("payments").select("id,quotation_id,amount,currency,status,created_at").order("created_at", { ascending: false }).limit(50)
        ]);
        for (const r of [rq,cl,qt,pr,py]) if (r.error) throw r.error;
        const clients = cl.data || [];
        setRequests((rq.data || []).map(item => ({...item, client: clients.find(c => c.id === item.client_id)})));
        setQuotes(qt.data || []); setProjects(pr.data || []); setPayments(py.data || []);
      } else {
        const { data: client, error: ce } = await supabase.from("clients").select("id,full_name,email,company_name").eq("user_id", userId).maybeSingle();
        if (ce) throw ce;
        if (client) {
          const { data: rq, error: re } = await supabase.from("service_requests").select("id,service_name,project_brief,status,created_at").eq("client_id", client.id).order("created_at", { ascending: false });
          if (re) throw re;
          const requestRows = rq || [];
          setRequests(requestRows);
          const ids = requestRows.map(r => r.id);
          if (ids.length) {
            const [qt,pr] = await Promise.all([
              supabase.from("quotations").select("id,request_id,amount,currency,details,status,valid_until,created_at").in("request_id", ids).order("created_at", { ascending: false }),
              supabase.from("projects").select("id,request_id,project_name,description,status,created_at,started_at,completed_at").in("request_id", ids).order("created_at", { ascending: false })
            ]);
            if (qt.error) throw qt.error; if (pr.error) throw pr.error;
            setQuotes(qt.data || []); setProjects(pr.data || []);
            const qids = (qt.data || []).map(q => q.id);
            if (qids.length) {
              const { data: py, error: pye } = await supabase.from("payments").select("id,quotation_id,amount,currency,payment_link,status,created_at,paid_at").in("quotation_id", qids);
              if (pye) throw pye; setPayments(py || []);
            } else setPayments([]);
          } else { setQuotes([]); setProjects([]); setPayments([]); }
        } else { setRequests([]); setQuotes([]); setProjects([]); setPayments([]); }
      }
      const { data: ns, error: ne } = await supabase.from("notifications").select("id,title,message,notification_type,read_at,created_at").eq("user_id", userId).order("created_at", { ascending: false }).limit(15);
      if (ne) throw ne;
      setNotifications(ns || []);
    } catch (e) { setError(e.message || "Could not load portal data."); }
    finally { setLoading(false); }
  }

  useEffect(() => { load(); }, [session?.user?.id]);
  async function markRead(id) {
    const { error: e } = await supabase.from("notifications").update({read_at:new Date().toISOString()}).eq("id",id);
    if (e) setError(e.message); else setNotifications(items => items.map(n => n.id === id ? {...n,read_at:new Date().toISOString()} : n));
  }
  if (!session) return null;
  return <section className="section portal-section" id="portal"><div className="container">
    <div className="portal-heading"><div><span className="eyebrow"><LayoutDashboard size={14}/> {role === "admin" ? "ADMIN WORKSPACE" : "CLIENT WORKSPACE"}</span><h2>{role === "admin" ? "Agency overview." : "Your project space."}</h2><p>Signed in as {session.user.email}</p></div><button className="btn btn-outline" onClick={load}><RefreshCw size={15}/> Refresh</button></div>
    {loading ? <p className="portal-state">Loading secure account data…</p> : error ? <p className="portal-error">{error}</p> : <>
      <div className="portal-stats"><div><span>Requests</span><strong>{requests.length}</strong></div><div><span>Quotations</span><strong>{quotes.length}</strong></div><div><span>Projects</span><strong>{projects.length}</strong></div><div><span>Payments</span><strong>{payments.length}</strong></div></div>
      {role === "admin" && <p className="portal-note">Admin view is read-only in this release. Management actions will be enabled after role and workflow verification.</p>}
      <div className="portal-columns"><div className="portal-panel"><h3><FolderKanban size={17}/> {role === "admin" ? "Recent inquiries" : "Your service requests"}</h3>{requests.length ? requests.map(r=><article className="portal-row" key={r.id}><div><strong>{r.service_name}</strong><p>{role === "admin" ? (r.client?.company_name || r.client?.full_name || "Client") + " · " : ""}{date(r.created_at)}</p><small>{r.project_brief || "No brief supplied"}</small></div><span className="status-pill">{r.status}</span></article>) : <p className="portal-empty">No requests to show yet.</p>}</div>
      <div className="portal-panel"><h3><FileText size={17}/> Quotations</h3>{quotes.length ? quotes.map(q=><article className="portal-row" key={q.id}><div><strong>{money(q.amount,q.currency)}</strong><p>{q.details || "Project quotation"} · {date(q.created_at)}</p></div><span className="status-pill">{q.status}</span></article>) : <p className="portal-empty">No quotations available yet.</p>}</div>
      <div className="portal-panel"><h3><FolderKanban size={17}/> Projects</h3>{projects.length ? projects.map(p=><article className="portal-row" key={p.id}><div><strong>{p.project_name}</strong><p>{p.description || date(p.created_at)}</p></div><span className="status-pill">{p.status}</span></article>) : <p className="portal-empty">No active projects yet.</p>}</div>
      <div className="portal-panel"><h3><CreditCard size={17}/> Payments</h3>{payments.length ? payments.map(p=><article className="portal-row" key={p.id}><div><strong>{money(p.amount,p.currency)}</strong><p>{p.payment_link ? <a href={p.payment_link} target="_blank" rel="noreferrer">Open payment link</a> : "Payment record"} · {date(p.created_at)}</p></div><span className="status-pill">{p.status}</span></article>) : <p className="portal-empty">No payment records yet.</p>}</div></div>
      <div className="portal-panel notifications-panel"><h3><Bell size={17}/> Notifications</h3>{notifications.length ? notifications.map(n=><article className="portal-row" key={n.id}><div><strong>{n.title}</strong><p>{n.message}</p><small>{date(n.created_at)}</small></div>{!n.read_at && <button className="text-btn" onClick={()=>markRead(n.id)}>Mark read</button>}</article>) : <p className="portal-empty">You're all caught up.</p>}</div>
    </>}
  </div></section>;
}

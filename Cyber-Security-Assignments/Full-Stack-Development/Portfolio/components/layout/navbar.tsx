"use client";

import { useState, useEffect } from "react";
import { motion, AnimatePresence } from "framer-motion";
import { useTheme } from "next-themes";
import Link from "next/link";
import { Moon, Sun, Menu, X, ArrowRight } from "lucide-react";
import { FaGithub, FaLinkedin } from "react-icons/fa";
import { portfolioConfig } from "@/config/portfolio";

const navLinks = [
  { name: "About", href: "#about" },
  { name: "Skills", href: "#skills" },
  { name: "Experience", href: "#experience" },
  { name: "Projects", href: "#projects" },
  { name: "Services", href: "#services" },
  { name: "Certificates", href: "#certificates" },
];

export const Navbar = () => {
  const [scrolled, setScrolled] = useState(false);
  const [activeSection, setActiveSection] = useState("");
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const { theme, setTheme } = useTheme();
  const [mounted, setMounted] = useState(false);

  useEffect(() => {
    setMounted(true);
    const handleScroll = () => {
      setScrolled(window.scrollY > 50);
    };

    window.addEventListener("scroll", handleScroll);
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  useEffect(() => {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            setActiveSection(`#${entry.target.id}`);
          }
        });
      },
      { rootMargin: "-50% 0px -50% 0px" }
    );

    const sections = document.querySelectorAll("section[id]");
    sections.forEach((section) => observer.observe(section));

    return () => {
      sections.forEach((section) => observer.unobserve(section));
    };
  }, []);

  const handleLinkClick = (e: React.MouseEvent<HTMLAnchorElement>, href: string) => {
    e.preventDefault();
    setMobileMenuOpen(false);
    const target = document.querySelector(href);
    if (target) {
      target.scrollIntoView({ behavior: "smooth" });
    }
  };

  return (
    <motion.header
      initial={{ y: -100, opacity: 0 }}
      animate={{ y: 0, opacity: 1 }}
      transition={{ duration: 0.8, ease: [0.16, 1, 0.3, 1] }}
      className="fixed top-0 left-0 right-0 z-50 flex justify-center px-4 pt-6 pb-4 pointer-events-none"
    >
      <div className={`pointer-events-auto flex items-center justify-between transition-all duration-500 ease-out ${
        scrolled 
          ? "bg-background/80 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.12)] rounded-full py-5 px-10 w-full max-w-6xl" 
          : "bg-transparent py-6 w-full max-w-7xl px-6"
      }`}>
        {/* Left: Brand */}
        <Link href="/" className="group relative block z-10 shrink-0 outline-none" onClick={(e) => handleLinkClick(e, '#home')}>
          <motion.div whileHover={{ scale: 1.05 }} className="flex items-center space-x-2">
            <div className="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center border border-primary/30 shadow-[0_0_15px_rgba(56,189,248,0.3)]">
              <span className="font-display font-bold text-lg tracking-tight text-primary">
                FN
              </span>
            </div>
          </motion.div>
        </Link>

        {/* Desktop Nav (Center) */}
        <nav className="hidden md:flex items-center space-x-3">
          {navLinks.map((link) => {
            const isActive = activeSection === link.href;
            return (
              <a 
                key={link.name} 
                href={link.href}
                onClick={(e) => handleLinkClick(e, link.href)}
                className={`relative px-6 py-3 group rounded-full overflow-hidden transition-colors outline-none`}
              >
                <span className={`relative z-10 text-lg font-semibold transition-colors duration-300 block ${isActive ? 'text-primary' : 'text-muted-foreground group-hover:text-foreground'}`}>
                  {link.name}
                </span>
                {isActive && (
                  <motion.span 
                    layoutId="activeNavBackground"
                    className="absolute inset-0 bg-primary/10 rounded-full"
                    initial={false}
                    transition={{ type: "spring", stiffness: 380, damping: 30 }}
                  />
                )}
                {!isActive && (
                  <span className="absolute inset-0 bg-white/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300 ease-out rounded-full" />
                )}
              </a>
            );
          })}
        </nav>

        {/* Right Actions */}
        <div className="hidden md:flex items-center space-x-3 z-10 shrink-0">
          <Link href={portfolioConfig.socials.github} target="_blank" className="text-muted-foreground hover:text-foreground transition-colors p-2 outline-none">
            <FaGithub className="w-5 h-5" />
          </Link>
          <Link href={portfolioConfig.socials.linkedin} target="_blank" className="text-muted-foreground hover:text-foreground transition-colors p-2 outline-none">
            <FaLinkedin className="w-5 h-5" />
          </Link>

          <button 
            onClick={() => setTheme(theme === 'dark' ? 'light' : 'dark')}
            className="text-muted-foreground hover:text-primary transition-colors flex items-center justify-center p-2 rounded-full outline-none"
            aria-label="Toggle Theme"
          >
            {mounted && theme === 'dark' ? <Sun className="w-5 h-5" /> : <Moon className="w-5 h-5" />}
          </button>
          
          <div className="h-6 w-px bg-border mx-2" />

          <a 
            href="#contact"
            onClick={(e) => handleLinkClick(e, '#contact')}
            className="group flex items-center space-x-2 bg-primary text-primary-foreground hover:bg-primary/90 px-5 py-2.5 rounded-full font-medium transition-all duration-300 shadow-[0_0_15px_rgba(56,189,248,0.3)] hover:shadow-[0_0_25px_rgba(56,189,248,0.5)] outline-none"
          >
            <span>Hire Me</span>
            <ArrowRight className="w-4 h-4 group-hover:translate-x-1 transition-transform" />
          </a>
        </div>

        {/* Mobile Menu Toggle */}
        <div className="flex items-center space-x-4 md:hidden z-10">
          <button 
            onClick={() => setTheme(theme === 'dark' ? 'light' : 'dark')}
            className="text-muted-foreground hover:text-primary transition-colors outline-none"
          >
            {mounted && theme === 'dark' ? <Sun className="w-5 h-5" /> : <Moon className="w-5 h-5" />}
          </button>
          <button 
            className="text-foreground p-2 outline-none"
            onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
          >
            {mobileMenuOpen ? <X className="w-6 h-6" /> : <Menu className="w-6 h-6" />}
          </button>
        </div>
      </div>

      {/* Mobile Menu Overlay */}
      <AnimatePresence>
        {mobileMenuOpen && (
          <motion.div
            initial={{ opacity: 0, y: -20, filter: "blur(10px)" }}
            animate={{ opacity: 1, y: 0, filter: "blur(0px)" }}
            exit={{ opacity: 0, y: -20, filter: "blur(10px)" }}
            transition={{ duration: 0.3 }}
            className="fixed inset-0 z-40 bg-background/95 backdrop-blur-xl pt-28 px-6 md:hidden flex flex-col pointer-events-auto overflow-y-auto"
          >
            <nav className="flex flex-col space-y-2 mb-12">
              {[...navLinks, { name: "Contact", href: "#contact" }].map((link, i) => {
                const isActive = activeSection === link.href;
                return (
                  <motion.div
                    key={link.name}
                    initial={{ opacity: 0, x: -20 }}
                    animate={{ opacity: 1, x: 0 }}
                    transition={{ delay: i * 0.05 }}
                  >
                    <a 
                      href={link.href} 
                      className={`block py-4 text-3xl font-display font-bold transition-colors ${isActive ? 'text-primary' : 'text-muted-foreground hover:text-foreground'}`}
                      onClick={(e) => handleLinkClick(e, link.href)}
                    >
                      {link.name}
                    </a>
                  </motion.div>
                );
              })}
            </nav>
            
            <motion.div 
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              transition={{ delay: 0.3 }}
              className="mt-auto pb-12 flex items-center space-x-6"
            >
              <Link href={portfolioConfig.socials.github} target="_blank" className="p-3 bg-secondary/10 rounded-full text-muted-foreground hover:text-primary transition-colors">
                <FaGithub className="w-6 h-6" />
              </Link>
              <Link href={portfolioConfig.socials.linkedin} target="_blank" className="p-3 bg-secondary/10 rounded-full text-muted-foreground hover:text-primary transition-colors">
                <FaLinkedin className="w-6 h-6" />
              </Link>
            </motion.div>
          </motion.div>
        )}
      </AnimatePresence>
    </motion.header>
  );
};

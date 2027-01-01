"use client";

import Link from "next/link";
import { Mail, ArrowUpRight } from "lucide-react";
import { FaGithub, FaLinkedin } from "react-icons/fa";
import { portfolioConfig } from "@/config/portfolio";

export const Footer = () => {
  const currentYear = new Date().getFullYear();

  return (
    <footer className="relative bg-[#050816] border-t border-slate-800 pt-8 pb-4 overflow-hidden">
      {/* Subtle background glow */}
      <div className="absolute top-0 left-1/2 -translate-x-1/2 w-1/2 h-px bg-linear-to-r from-transparent via-primary to-transparent opacity-50" />
      <div className="absolute inset-0 bg-linear-to-r from-primary/10 to-secondary/10 pointer-events-none" />

      <div className="container mx-auto px-6 relative z-10">
        <div className="grid grid-cols-1 md:grid-cols-12 gap-8 mb-8 text-center md:text-left">
          {/* Brand & Socials */}
          <div className="md:col-span-4 flex flex-col items-center md:items-start">
            <Link href="/" className="inline-block mb-3">
              <h2 className="text-3xl font-bold font-display text-gradient-primary">
                {portfolioConfig.name}
              </h2>
            </Link>
            <p className="text-slate-300 max-w-sm mb-5 text-base md:text-lg">
              {portfolioConfig.tagline}
            </p>
            <div className="flex items-center space-x-4">
              <Link
                href={portfolioConfig.socials.github}
                target="_blank"
                className="p-3 rounded-full bg-secondary/20 text-secondary hover:bg-secondary/40 hover:scale-110 transition-all duration-300"
              >
                <FaGithub className="w-5 h-5" />
              </Link>
              <Link
                href={portfolioConfig.socials.linkedin}
                target="_blank"
                className="p-3 rounded-full bg-secondary/20 text-secondary hover:bg-secondary/40 hover:scale-110 transition-all duration-300"
              >
                <FaLinkedin className="w-5 h-5" />
              </Link>
              <Link
                href={`mailto:${portfolioConfig.socials.email}`}
                className="p-3 rounded-full bg-secondary/20 text-secondary hover:bg-secondary/40 hover:scale-110 transition-all duration-300"
              >
                <Mail className="w-5 h-5" />
              </Link>
            </div>
          </div>

          {/* Navigation - Centered horizontally */}
          <div className="md:col-span-4 flex flex-col items-center text-center">
            <div>
              <h3 className="text-xl font-bold text-slate-100 mb-5 font-mono tracking-wide">Navigation</h3>
              <ul className="flex flex-wrap justify-center gap-x-6 gap-y-4">
                {['About', 'Skills', 'Experience', 'Projects', 'Services', 'Contact'].map((item) => (
                  <li key={item}>
                    <Link href={`#${item.toLowerCase()}`} className="text-lg text-slate-300 hover:text-primary transition-colors flex items-center group font-medium">
                      <span>{item}</span>
                      <ArrowUpRight className="w-4 h-4 ml-1 opacity-0 -translate-y-1 translate-x-1 group-hover:opacity-100 group-hover:translate-y-0 group-hover:translate-x-0 transition-all" />
                    </Link>
                  </li>
                ))}
              </ul>
            </div>
          </div>

          {/* Status - Centered in its section */}
          <div className="md:col-span-4 flex flex-col items-center text-center">
            <h3 className="text-xl font-bold text-slate-100 mb-5 font-mono tracking-wide">Status</h3>
            <div className="glassmorphism p-5 rounded-xl border border-slate-700/50 inline-block bg-white/5">
              <div className="flex items-center justify-center space-x-3 text-lg font-medium mb-3">
                <span className="relative flex h-3 w-3">
                  <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-success opacity-75"></span>
                  <span className="relative inline-flex rounded-full h-3 w-3 bg-success"></span>
                </span>
                <span className="text-slate-100">{portfolioConfig.status.text}</span>
              </div>
              <p className="text-base text-slate-400">Based in {portfolioConfig.location}</p>
            </div>
          </div>
        </div>

        <div className="flex justify-center pt-6 border-t border-slate-800/80 text-center">
          <p className="text-base text-slate-400">
            © {currentYear} {portfolioConfig.name}. All rights reserved.
          </p>
        </div>
      </div>
    </footer>
  );
};

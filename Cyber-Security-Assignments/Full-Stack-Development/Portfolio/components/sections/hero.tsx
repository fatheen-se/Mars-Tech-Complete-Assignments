"use client";

import { useEffect, useRef, useState } from "react";
import { motion, useMotionValue, useTransform, useSpring, AnimatePresence } from "framer-motion";
import { portfolioConfig } from "@/config/portfolio";
import { ArrowRight, Download, Code, Shield, Cloud, Terminal, Database, Cpu, TerminalSquare } from "lucide-react";
import Link from "next/link";
import Image from "next/image";

export const Hero = () => {
  const [currentRole, setCurrentRole] = useState(0);
  
  useEffect(() => {
    const interval = setInterval(() => {
      setCurrentRole((prev) => (prev + 1) % portfolioConfig.roles.length);
    }, 3500);
    return () => clearInterval(interval);
  }, []);

  // Magnetic Photo Effect
  const photoRef = useRef<HTMLDivElement>(null);
  const x = useMotionValue(0);
  const y = useMotionValue(0);
  const springConfig = { damping: 20, stiffness: 120, mass: 0.5 };
  const rotateX = useSpring(useTransform(y, [-150, 150], [10, -10]), springConfig);
  const rotateY = useSpring(useTransform(x, [-150, 150], [-10, 10]), springConfig);

  const handleMouseMove = (e: React.MouseEvent<HTMLDivElement>) => {
    if (!photoRef.current) return;
    const rect = photoRef.current.getBoundingClientRect();
    const centerX = rect.left + rect.width / 2;
    const centerY = rect.top + rect.height / 2;
    x.set(e.clientX - centerX);
    y.set(e.clientY - centerY);
  };

  const handleMouseLeave = () => {
    x.set(0);
    y.set(0);
  };

  return (
    <section id="hero" className="relative min-h-screen flex items-center pt-24 pb-12 overflow-hidden">
      {/* Background ambient light */}
      <div className="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div className="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-primary/10 rounded-full blur-[150px]" />
        <div className="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-secondary/10 rounded-full blur-[150px]" />
      </div>

      <div className="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-16 items-center relative z-10">
        
        {/* Left Side: Content (60%) */}
        <div className="lg:col-span-7 flex flex-col items-start text-left z-20">
          <motion.div
            initial={{ opacity: 0, scale: 0.9 }}
            animate={{ opacity: 1, scale: 1 }}
            transition={{ duration: 0.6, ease: "easeOut" }}
            className="mb-6 inline-flex items-center space-x-2 bg-background/50 border border-primary/20 backdrop-blur-md rounded-full px-5 py-2 shadow-[0_0_15px_rgba(56,189,248,0.15)]"
          >
            <span className="relative flex h-2.5 w-2.5">
              <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
              <span className="relative inline-flex rounded-full h-2.5 w-2.5 bg-primary"></span>
            </span>
            <span className="text-sm font-semibold text-primary tracking-widest uppercase">Hi, I&apos;m</span>
          </motion.div>

          <motion.h1
            initial={{ opacity: 0, y: 30 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.7, delay: 0.1, ease: "easeOut" }}
            className="text-5xl sm:text-6xl md:text-8xl font-black font-display tracking-tighter mb-4 flex flex-wrap gap-x-4"
          >
            <span className="text-transparent bg-clip-text bg-linear-to-r from-foreground via-foreground to-foreground/60 leading-tight">
              {portfolioConfig.name.split(" ")[0]}
            </span>
            <span className="text-gradient-primary leading-tight">
              {portfolioConfig.name.split(" ").slice(1).join(" ")}
            </span>
          </motion.h1>

          <div className="h-14 md:h-16 mb-6 overflow-hidden">
            <AnimatePresence mode="wait">
              <motion.h2
                key={currentRole}
                initial={{ y: 50, opacity: 0, rotateX: -90 }}
                animate={{ y: 0, opacity: 1, rotateX: 0 }}
                exit={{ y: -50, opacity: 0, rotateX: 90 }}
                transition={{ duration: 0.6, ease: "anticipate" }}
                className="text-2xl sm:text-3xl md:text-4xl font-light text-muted-foreground font-display"
                style={{ transformOrigin: "bottom" }}
              >
                Building <span className="font-semibold text-foreground">{portfolioConfig.roles[currentRole]}</span>
              </motion.h2>
            </AnimatePresence>
          </div>

          <motion.p
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.7, delay: 0.3 }}
            className="text-base md:text-lg text-muted-foreground/80 mb-10 max-w-2xl leading-relaxed text-justify border-l-4 border-primary/40 pl-6"
          >
            I am a passionate and results-driven Full Stack Developer with expertise in building robust, scalable web and mobile applications. I specialize in developing end-to-end solutions that drive business growth and enhance user experiences.
          </motion.p>

          <motion.div
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.7, delay: 0.4 }}
            className="flex flex-wrap items-center gap-6"
          >
            <Link href="#contact" className="group relative px-8 py-4 bg-foreground text-background font-bold rounded-xl overflow-hidden hover:scale-105 transition-all duration-300 shadow-lg">
              <span className="relative z-10 flex items-center">
                Start a Project
                <ArrowRight className="ml-2 w-5 h-5 group-hover:translate-x-1 transition-transform" />
              </span>
              <div className="absolute inset-0 bg-primary translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-in-out" />
            </Link>
            
            <a href="#projects" className="group relative px-8 py-4 bg-primary/10 text-primary font-bold rounded-xl overflow-hidden hover:scale-105 transition-all duration-300 flex items-center border border-primary/30 hover:border-primary/60 hover:shadow-[0_0_20px_rgba(56,189,248,0.3)]">
              <Code className="mr-2 w-5 h-5 group-hover:rotate-12 transition-transform" />
              <span>View Work</span>
            </a>
          </motion.div>
          
          {/* Tech Stack Mini Display */}
          <motion.div 
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            transition={{ delay: 0.8, duration: 1 }}
            className="mt-16 flex items-center space-x-4 border-t border-border/40 pt-8 w-full max-w-md"
          >
             <span className="text-sm text-muted-foreground font-medium uppercase tracking-widest">Tech Stack</span>
             <div className="h-px flex-1 bg-border/40" />
             <div className="flex space-x-3">
               {["Python", "React", "PHP", "MySQL"].map((tech, i) => (
                 <span key={i} className="text-xs font-semibold px-2 py-1 bg-secondary/10 text-secondary rounded-md">
                   {tech}
                 </span>
               ))}
             </div>
          </motion.div>
        </div>

        {/* Right Side: Animated Profile Photo (40%) */}
        <div className="lg:col-span-5 flex justify-center items-center relative h-[550px]">
           <motion.div 
              ref={photoRef}
              onMouseMove={handleMouseMove}
              onMouseLeave={handleMouseLeave}
              style={{ rotateX, rotateY }}
              className="relative w-72 h-72 sm:w-80 sm:h-80 md:w-[400px] md:h-[400px] flex items-center justify-center cursor-crosshair z-20"
              initial={{ scale: 0.8, opacity: 0 }}
              animate={{ scale: 1, opacity: 1 }}
              transition={{ duration: 1, ease: "easeOut" }}
           >
              {/* Outer Glow */}
              <div className="absolute inset-[-10%] rounded-full bg-linear-to-tr from-primary/30 to-secondary/30 blur-2xl animate-pulse" />

              {/* Decorative Concentric Rings */}
              <svg className="absolute w-[140%] h-[140%] animate-[spin_40s_linear_infinite] opacity-30 pointer-events-none" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="48" fill="none" stroke="currentColor" strokeWidth="0.2" className="text-primary" strokeDasharray="2 4" />
                <circle cx="50" cy="50" r="42" fill="none" stroke="currentColor" strokeWidth="0.1" className="text-secondary" />
              </svg>

              <svg className="absolute w-[115%] h-[115%] animate-[spin_30s_linear_infinite_reverse] opacity-50 pointer-events-none" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="48" fill="none" stroke="currentColor" strokeWidth="0.3" className="text-primary" strokeDasharray="5 5" />
              </svg>

              {/* Glowing Inner Border */}
              <div className="absolute inset-0 rounded-full bg-linear-to-tr from-primary via-purple-500 to-secondary p-[3px] shadow-[0_0_30px_rgba(56,189,248,0.3)] z-10">
                 <div className="w-full h-full rounded-full bg-background" />
              </div>

              {/* Photo Image */}
              <div className="absolute inset-1.5 rounded-full overflow-hidden flex items-center justify-center bg-muted z-20">
                 {portfolioConfig.photo.url ? (
                    <Image 
                       src={portfolioConfig.photo.url} 
                       alt={portfolioConfig.name}
                       fill
                       className="object-cover scale-110 hover:scale-100 transition-transform duration-700 ease-out"
                       priority
                    />
                 ) : (
                    <span className="text-8xl font-display font-bold text-gradient-primary">
                       {portfolioConfig.photo.initials}
                    </span>
                 )}
              </div>

              {/* Floating Element 1 - Top Left */}
              <motion.div 
                animate={{ y: [0, -15, 0], rotate: [0, -5, 0] }}
                transition={{ duration: 6, repeat: Infinity, ease: "easeInOut" }}
                className="absolute -top-4 -left-12 sm:-left-16 glassmorphism px-4 py-3 rounded-2xl border border-white/10 shadow-2xl flex items-center space-x-3 z-30"
              >
                 <div className="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center">
                    <Database size={20} className="text-primary" />
                 </div>
                 <div>
                    <p className="text-xs text-muted-foreground font-medium uppercase tracking-wider">Backend</p>
                    <p className="text-sm font-bold text-foreground">Python & PHP</p>
                 </div>
              </motion.div>

              {/* Floating Element 2 - Bottom Right */}
              <motion.div 
                animate={{ y: [0, 15, 0], rotate: [0, 5, 0] }}
                transition={{ duration: 7, repeat: Infinity, ease: "easeInOut", delay: 1 }}
                className="absolute -bottom-8 -right-8 sm:-right-12 glassmorphism px-4 py-3 rounded-2xl border border-white/10 shadow-2xl flex items-center space-x-3 z-30"
              >
                 <div className="w-10 h-10 rounded-full bg-secondary/20 flex items-center justify-center">
                    <Cpu size={20} className="text-secondary" />
                 </div>
                 <div>
                    <p className="text-xs text-muted-foreground font-medium uppercase tracking-wider">Frontend</p>
                    <p className="text-sm font-bold text-foreground">React.js</p>
                 </div>
              </motion.div>

              {/* Floating Element 3 - Top Right */}
              <motion.div 
                animate={{ y: [0, -10, 0], rotate: [0, 4, 0] }}
                transition={{ duration: 6.5, repeat: Infinity, ease: "easeInOut", delay: 0.5 }}
                className="absolute top-10 -right-16 sm:-right-24 glassmorphism px-4 py-3 rounded-2xl border border-white/10 shadow-2xl flex items-center space-x-3 z-30 hidden sm:flex"
              >
                 <div className="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center">
                    <Code size={20} className="text-purple-400" />
                 </div>
                 <div>
                    <p className="text-xs text-muted-foreground font-medium uppercase tracking-wider">Systems</p>
                    <p className="text-sm font-bold text-foreground">C# & SQL</p>
                 </div>
              </motion.div>

              {/* Floating Element 4 - Bottom Left */}
              <motion.div 
                animate={{ y: [0, 12, 0], rotate: [0, -4, 0] }}
                transition={{ duration: 5.5, repeat: Infinity, ease: "easeInOut", delay: 1.5 }}
                className="absolute bottom-10 -left-16 sm:-left-24 glassmorphism px-4 py-3 rounded-2xl border border-white/10 shadow-2xl flex items-center space-x-3 z-30 hidden sm:flex"
              >
                 <div className="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center">
                    <TerminalSquare size={20} className="text-blue-400" />
                 </div>
                 <div>
                    <p className="text-xs text-muted-foreground font-medium uppercase tracking-wider">Core</p>
                    <p className="text-sm font-bold text-foreground">Java & TS</p>
                 </div>
              </motion.div>
           </motion.div>
           
           {/* Particle Field (Deep Background) */}
           <div className="absolute inset-0 z-0">
             {[...Array(20)].map((_, i) => (
               <motion.div
                 key={i}
                 className="absolute w-1.5 h-1.5 bg-primary/40 rounded-full blur-[1px]"
                 initial={{ 
                   x: (i * 47) % 500 - 250, 
                   y: (i * 53) % 500 - 250 
                 }}
                 animate={{ 
                   y: [null, -((i * 13) % 200) - 100],
                   x: [null, ((i * 7) % 100) - 50],
                   opacity: [0, 0.8, 0],
                   scale: [0.5, 1.5, 0.5]
                 }}
                 transition={{ 
                   duration: (i % 5) + 4,
                   repeat: Infinity,
                   ease: "easeInOut",
                   delay: (i % 7) * 0.5
                 }}
               />
             ))}
           </div>

        </div>
      </div>
    </section>
  );
};

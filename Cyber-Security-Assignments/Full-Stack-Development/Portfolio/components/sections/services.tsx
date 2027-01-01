"use client";

import { useRef, useState, useEffect } from "react";
import { motion } from "framer-motion";
import { portfolioConfig } from "@/config/portfolio";
import { Code, Shield, Cloud, Terminal, BrainCircuit, Network, type LucideIcon } from "lucide-react";

const iconMap: Record<string, LucideIcon> = {
  Code,
  Shield,
  Cloud,
  Terminal,
  BrainCircuit,
  Network
};

const ServiceCard = ({ service, index }: { service: typeof portfolioConfig.services[0], index: number }) => {
  const cardRef = useRef<HTMLDivElement>(null);
  const [mousePosition, setMousePosition] = useState({ x: 0, y: 0 });
  const [isHovering, setIsHovering] = useState(false);

  const handleMouseMove = (e: React.MouseEvent<HTMLDivElement>) => {
    if (!cardRef.current) return;
    const rect = cardRef.current.getBoundingClientRect();
    setMousePosition({
      x: e.clientX - rect.left,
      y: e.clientY - rect.top,
    });
  };

  const Icon = iconMap[service.icon] || Code;

  return (
    <motion.div
      initial={{ opacity: 0, y: 20 }}
      whileInView={{ opacity: 1, y: 0 }}
      viewport={{ once: true }}
      transition={{ delay: index * 0.1 }}
      ref={cardRef}
      onMouseMove={handleMouseMove}
      onMouseEnter={() => setIsHovering(true)}
      onMouseLeave={() => setIsHovering(false)}
      className="relative p-px rounded-3xl bg-border/50 overflow-hidden group"
    >
      {/* Dynamic Lighting Border */}
      <div 
        className="absolute inset-0 transition-opacity duration-300 pointer-events-none"
        style={{
          background: isHovering 
            ? `radial-gradient(400px circle at ${mousePosition.x}px ${mousePosition.y}px, rgba(56,189,248,0.4), transparent 40%)`
            : 'transparent'
        }}
      />
      
      <div className="relative h-full bg-[#070b1d] rounded-[calc(1.5rem-1px)] p-8 overflow-hidden">
        {/* Dynamic Inner Light */}
        <div 
          className="absolute inset-0 transition-opacity duration-300 pointer-events-none opacity-0 group-hover:opacity-100"
          style={{
            background: isHovering 
              ? `radial-gradient(400px circle at ${mousePosition.x}px ${mousePosition.y}px, rgba(56,189,248,0.06), transparent 40%)`
              : 'transparent'
          }}
        />

        <div className="relative z-10 flex flex-col h-full">
          <div className="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center mb-6 text-primary group-hover:scale-110 group-hover:bg-primary/20 transition-all duration-300">
            <Icon className="w-6 h-6" />
          </div>
          
          <h3 className="text-xl font-bold font-display text-slate-100 mb-3">{service.title}</h3>
          <p className="text-slate-300 text-sm leading-relaxed">{service.description}</p>
        </div>
      </div>
    </motion.div>
  );
};

export const Services = () => {
  return (
    <section id="services" className="py-24 relative bg-background">
      <div className="container mx-auto px-6">
        <div className="text-center mb-16">
          <motion.h2 
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            className="text-3xl md:text-5xl font-bold font-display mb-4"
          >
            Specialized Expertise
          </motion.h2>
          <motion.div 
            initial={{ opacity: 0, scaleX: 0 }}
            whileInView={{ opacity: 1, scaleX: 1 }}
            viewport={{ once: true }}
            className="w-20 h-1 bg-linear-to-r from-primary to-secondary rounded-full mx-auto"
          />
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
          {portfolioConfig.services.map((service, index) => (
            <ServiceCard key={service.title} service={service} index={index} />
          ))}
        </div>
      </div>
    </section>
  );
};

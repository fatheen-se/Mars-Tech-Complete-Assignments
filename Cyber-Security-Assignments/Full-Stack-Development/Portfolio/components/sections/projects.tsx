"use client";

import { useState } from "react";
import Image from "next/image";
import { motion, AnimatePresence } from "framer-motion";
import { portfolioConfig } from "@/config/portfolio";
import { ExternalLink, BookMarked, Lock, Globe } from "lucide-react";
import Link from "next/link";

const ProjectCard = ({ project, index }: { project: typeof portfolioConfig.projects[0], index: number }) => {
  const isPrivate = project.visibility === 'private';
  const isFeatured = index < 2;

  return (
    <motion.div
      layout
      initial={{ opacity: 0, y: 30 }}
      animate={{ opacity: 1, y: 0 }}
      exit={{ opacity: 0, scale: 0.9 }}
      whileHover={{ y: -8, scale: 1.02 }}
      transition={{ 
        duration: 0.5, 
        delay: index * 0.08,
        type: "spring",
        stiffness: 100,
        damping: 15
      }}
      className="group relative"
    >
      <div className={`absolute inset-0 bg-linear-to-br from-primary/10 to-secondary/10 rounded-xl blur-xl transition-opacity duration-500 ${isFeatured ? 'opacity-50 group-hover:opacity-100' : 'opacity-0 group-hover:opacity-100'}`} />
      
      <div className={`relative h-full glassmorphism rounded-xl p-5 border transition-all flex flex-col bg-background/40 backdrop-blur-md ${isFeatured ? 'border-primary/50 shadow-[0_0_20px_rgba(56,189,248,0.2)] group-hover:border-primary group-hover:shadow-[0_0_30px_rgba(56,189,248,0.4)]' : 'border-white/5 group-hover:border-primary/30'}`}>
        
        {isFeatured && (
          <div className="absolute -top-3 -right-3 z-20">
            <div className="bg-linear-to-r from-primary to-secondary text-white text-[10px] font-bold px-3 py-1.5 rounded-full shadow-lg uppercase tracking-wider">
              Featured Project
            </div>
          </div>
        )}

        {/* Project Image */}
        {project.image && (
          <div className={`relative w-full mb-5 rounded-lg overflow-hidden border border-white/5 bg-white/5 ${isFeatured ? 'h-64 md:h-72' : 'h-48'}`}>
            <Image src={project.image} alt={project.title} fill className="object-cover group-hover:scale-105 transition-transform duration-500" />
            {project.mainLanguage && (
              <div className="absolute bottom-3 left-3 bg-background/90 backdrop-blur-md px-3 py-1 rounded-md text-xs font-mono border border-white/10 text-primary font-bold shadow-lg">
                {project.mainLanguage}
              </div>
            )}
          </div>
        )}

        <div className="flex justify-between items-start mb-3">
          <div className="flex items-center space-x-2">
            <BookMarked className="w-5 h-5 text-primary shrink-0" />
            {isPrivate ? (
              <h3 className={`font-bold font-display text-primary line-clamp-2 ${isFeatured ? 'text-2xl' : 'text-lg'}`}>
                {project.title}
              </h3>
            ) : (
              <Link href={project.link} className={`font-bold font-display text-primary hover:underline decoration-primary/50 underline-offset-4 line-clamp-2 ${isFeatured ? 'text-2xl' : 'text-lg'}`}>
                {project.title}
              </Link>
            )}
          </div>
          <div className={`flex shrink-0 items-center space-x-1 text-[10px] font-bold px-2 py-0.5 rounded-full border ml-2 ${isPrivate ? 'bg-secondary/10 text-secondary border-secondary/20' : 'bg-success/10 text-success border-success/20'}`}>
            {isPrivate ? <Lock className="w-3 h-3" /> : <Globe className="w-3 h-3" />}
            <span className="uppercase">{project.visibility}</span>
          </div>
        </div>
        
        <p className={`text-muted-foreground flex-1 mb-5 leading-relaxed ${isFeatured ? 'text-base' : 'text-sm line-clamp-3'}`}>
          {project.description}
        </p>
        
        <div className="mt-auto pt-4 border-t border-white/5">
          <div className="flex flex-wrap gap-2 mb-5">
            {project.tech.map(tech => (
              <span key={tech} className="text-xs text-foreground/70 flex items-center bg-white/5 px-2 py-1 rounded-md">
                <span className="w-1.5 h-1.5 rounded-full bg-primary/50 mr-1.5" />
                {tech}
              </span>
            ))}
          </div>
          {!isPrivate && (
            <Link 
              href={project.link} 
              target="_blank" 
              rel="noopener noreferrer"
              className={`group/btn flex items-center justify-center w-full gap-2 rounded-lg font-medium transition-all duration-300 border ${isFeatured ? 'py-3 bg-primary text-primary-foreground hover:bg-primary/90 border-transparent shadow-[0_0_15px_rgba(56,189,248,0.3)] hover:shadow-[0_0_25px_rgba(56,189,248,0.5)]' : 'py-2.5 bg-primary/10 hover:bg-primary text-primary hover:text-primary-foreground border-primary/20 hover:border-primary hover:shadow-[0_0_20px_rgba(56,189,248,0.4)]'}`}
            >
              <ExternalLink className={`w-4 h-4 transition-transform ${isFeatured ? 'group-hover/btn:rotate-12' : 'group-hover/btn:-translate-y-0.5 group-hover/btn:translate-x-0.5'}`} />
              <span>Project</span>
            </Link>
          )}
        </div>
      </div>
    </motion.div>
  );
};

export const Projects = () => {

  return (
    <section id="projects" className="py-24 relative">
      <div className="container mx-auto px-6">
        <div className="flex flex-col items-center justify-center text-center mb-12 gap-4">
          <div className="flex flex-col items-center">
            <motion.h2 
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              className="text-3xl md:text-5xl font-bold font-display mb-4"
            >
              Projects
            </motion.h2>
            <motion.div 
              initial={{ opacity: 0, scaleX: 0 }}
              whileInView={{ opacity: 1, scaleX: 1 }}
              viewport={{ once: true }}
              className="w-20 h-1 bg-linear-to-r from-primary to-secondary rounded-full origin-center mx-auto mb-4"
            />
            <p className="text-muted-foreground max-w-xl mx-auto">
              A curated collection of my {portfolioConfig.projects.length} major projects, spanning enterprise resource planning platforms, comprehensive management systems, and core systems engineering.
            </p>
          </div>
        </div>

        <div className="flex flex-col gap-6">
          {/* Featured Projects - 2 Columns */}
          <motion.div layout className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <AnimatePresence mode="popLayout">
              {portfolioConfig.projects.slice(0, 2).map((project, index) => (
                <ProjectCard key={project.id} project={project} index={index} />
              ))}
            </AnimatePresence>
          </motion.div>

          {/* Regular Projects - 3 Columns */}
          <motion.div layout className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <AnimatePresence mode="popLayout">
              {portfolioConfig.projects.slice(2).map((project, index) => (
                <ProjectCard key={project.id} project={project} index={index + 2} />
              ))}
            </AnimatePresence>
          </motion.div>
        </div>
      </div>
    </section>
  );
};

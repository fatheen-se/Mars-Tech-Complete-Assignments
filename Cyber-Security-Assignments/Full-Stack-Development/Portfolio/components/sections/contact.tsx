"use client";

import { useState } from "react";
import { motion } from "framer-motion";
import { useForm } from "react-hook-form";
import { zodResolver } from "@hookform/resolvers/zod";
import * as z from "zod";
import { Send, CheckCircle2, AlertCircle } from "lucide-react";
import { portfolioConfig } from "@/config/portfolio";

const formSchema = z.object({
  name: z.string().min(2, "Name must be at least 2 characters"),
  email: z.string().email("Please enter a valid email address"),
  message: z.string().min(10, "Message must be at least 10 characters"),
});

type FormValues = z.infer<typeof formSchema>;

export const Contact = () => {
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [submitStatus, setSubmitStatus] = useState<"idle" | "success" | "error">("idle");

  const {
    register,
    handleSubmit,
    reset,
    formState: { errors },
  } = useForm<FormValues>({
    resolver: zodResolver(formSchema),
  });

  const onSubmit = async (data: FormValues) => {
    setIsSubmitting(true);
    setSubmitStatus("idle");
    
    try {
      // Simulate API call for form submission
      await new Promise((resolve) => setTimeout(resolve, 1500));
      console.log("Form Data:", data);
      
      // In production, connect to EmailJS or an API endpoint here:
      // await fetch('/api/contact', { method: 'POST', body: JSON.stringify(data) })

      setSubmitStatus("success");
      reset();
    } catch (error) {
      console.error(error);
      setSubmitStatus("error");
    } finally {
      setIsSubmitting(false);
      // Reset status after a few seconds
      setTimeout(() => {
        if (submitStatus !== "idle") setSubmitStatus("idle");
      }, 5000);
    }
  };

  return (
    <section id="contact" className="py-24 relative overflow-hidden">
      {/* Background Glow */}
      <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-secondary/10 rounded-full blur-[120px] pointer-events-none" />

      <div className="container mx-auto px-6 relative z-10">
        <div className="max-w-4xl mx-auto glassmorphism p-8 md:p-12 rounded-3xl">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            
            {/* Left Side: Content */}
            <div>
              <motion.h2 
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                className="text-3xl md:text-5xl font-bold font-display mb-4"
              >
                Let&apos;s Build Something
              </motion.h2>
              <motion.p 
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ delay: 0.1 }}
                className="text-muted-foreground mb-8"
              >
                Whether it&apos;s a scalable cloud architecture, a robust security audit, or a cutting-edge web application, I&apos;m ready to help bring your vision to life.
              </motion.p>

              <motion.div 
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ delay: 0.2 }}
                className="space-y-4"
              >
                <div className="flex items-center space-x-4 p-4 rounded-xl bg-background/50 border border-border">
                   <div className="w-2 h-2 rounded-full bg-success animate-pulse" />
                   <div>
                      <p className="text-sm text-muted-foreground">Current Status</p>
                      <p className="font-semibold text-foreground">{portfolioConfig.status.text}</p>
                   </div>
                </div>
                
                <a 
                  href={`mailto:${portfolioConfig.socials.email}`} 
                  className="flex items-center space-x-4 p-4 rounded-xl glassmorphism hover:bg-white/5 transition-colors group"
                >
                   <div className="text-primary group-hover:scale-110 transition-transform">
                      <Send className="w-5 h-5" />
                   </div>
                   <div>
                      <p className="text-sm text-muted-foreground">Direct Email</p>
                      <p className="font-semibold text-foreground">{portfolioConfig.socials.email}</p>
                   </div>
                </a>
              </motion.div>
            </div>

            {/* Right Side: Form */}
            <motion.div
              initial={{ opacity: 0, scale: 0.95 }}
              whileInView={{ opacity: 1, scale: 1 }}
              viewport={{ once: true }}
              transition={{ delay: 0.3 }}
            >
              <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
                
                {/* Floating Label Input for Name */}
                <div className="relative">
                  <input
                    {...register("name")}
                    type="text"
                    id="name"
                    placeholder=" "
                    className="block w-full px-4 pt-6 pb-2 text-foreground bg-background/50 border border-border rounded-xl appearance-none focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary peer transition-all"
                  />
                  <label 
                    htmlFor="name"
                    className="absolute text-sm text-muted-foreground duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-left left-4 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3 peer-focus:text-primary"
                  >
                    Your Name
                  </label>
                  {errors.name && <p className="text-xs text-destructive mt-1 absolute -bottom-5">{errors.name.message}</p>}
                </div>

                {/* Floating Label Input for Email */}
                <div className="relative">
                  <input
                    {...register("email")}
                    type="email"
                    id="email"
                    placeholder=" "
                    className="block w-full px-4 pt-6 pb-2 text-foreground bg-background/50 border border-border rounded-xl appearance-none focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary peer transition-all"
                  />
                  <label 
                    htmlFor="email"
                    className="absolute text-sm text-muted-foreground duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-left left-4 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3 peer-focus:text-primary"
                  >
                    Email Address
                  </label>
                  {errors.email && <p className="text-xs text-destructive mt-1 absolute -bottom-5">{errors.email.message}</p>}
                </div>

                {/* Floating Label Textarea for Message */}
                <div className="relative">
                  <textarea
                    {...register("message")}
                    id="message"
                    rows={4}
                    placeholder=" "
                    className="block w-full px-4 pt-6 pb-2 text-foreground bg-background/50 border border-border rounded-xl appearance-none focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary peer transition-all resize-none"
                  />
                  <label 
                    htmlFor="message"
                    className="absolute text-sm text-muted-foreground duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-left left-4 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3 peer-focus:text-primary"
                  >
                    Project Details
                  </label>
                  {errors.message && <p className="text-xs text-destructive mt-1 absolute -bottom-5">{errors.message.message}</p>}
                </div>

                <button
                  type="submit"
                  disabled={isSubmitting}
                  className="w-full relative overflow-hidden group px-8 py-4 bg-primary text-primary-foreground font-bold rounded-xl transition-all duration-300 disabled:opacity-70 disabled:cursor-not-allowed mt-4"
                >
                  <span className="relative z-10 flex items-center justify-center">
                    {isSubmitting ? (
                      <span className="flex items-center">
                        <svg className="animate-spin -ml-1 mr-3 h-5 w-5 text-primary-foreground" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                          <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                          <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Sending...
                      </span>
                    ) : submitStatus === "success" ? (
                      <span className="flex items-center text-primary-foreground">
                        <CheckCircle2 className="w-5 h-5 mr-2" />
                        Message Sent
                      </span>
                    ) : submitStatus === "error" ? (
                      <span className="flex items-center text-primary-foreground">
                        <AlertCircle className="w-5 h-5 mr-2" />
                        Error Sending
                      </span>
                    ) : (
                      "Send Message"
                    )}
                  </span>
                  <div className="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out" />
                </button>
              </form>
            </motion.div>

          </div>
        </div>
      </div>
    </section>
  );
};

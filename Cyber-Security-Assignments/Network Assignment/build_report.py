import os
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.units import inch
from reportlab.platypus import SimpleDocTemplate, Paragraph, Spacer, Table, TableStyle, Image, PageBreak
from reportlab.lib import colors

base = r"C:\Users\hp pavillion 15\Desktop\Mars-Tech-Assignments\Cyber-Security-Assignments\Network Assignment"
screens = os.path.join(base, "screenshots")
out = os.path.join(base, "M.N.Fatheen_0037_CyberSecurityAssignment_02_NetworkTrafficAnalysis.pdf")

styles = getSampleStyleSheet()
title = styles['Title']
h1 = styles['Heading1']
h2 = styles['Heading2']
body = styles['BodyText']
small = ParagraphStyle('small', parent=body, fontSize=9)

doc = SimpleDocTemplate(out, pagesize=A4, leftMargin=0.8*inch, rightMargin=0.8*inch, topMargin=0.8*inch, bottomMargin=0.8*inch)
story = []

def P(text, style=body):
    story.append(Paragraph(text, style))
    story.append(Spacer(1, 6))

def img(name, caption):
    path = os.path.join(screens, name)
    im = Image(path, width=6.6*inch, height=3.5*inch)
    story.append(im)
    story.append(Paragraph(caption, small))
    story.append(Spacer(1, 10))

# Cover page
P("Mars Tech Campus", title)
P("Cyber Security Assignment 02 - Practical", h1)
P("Network Traffic Analysis &amp; Investigation Using Wireshark", h2)
P("Student Name: M.N.Fatheen")
P("Student ID: 0037")
P("Submission Date: 02/01/2027")
P("Mode: Individual Assignment")
P("Tools: Wireshark and sample PCAP files")
story.append(PageBreak())

# Introduction
P("1. Introduction", h1)
P("Purpose of the assignment: To use Wireshark to investigate recorded network traffic. The work covers IP addresses, protocols, ports, TCP communication, DNS queries, and basic HTTP requests and responses. The result is a professional, evidence-based network investigation report.")
P("Network traffic analysis is the process of capturing and inspecting packets that travel between devices on a network. It helps security professionals understand communication, find unusual activity, and support incident investigation.")

# Tools and methodology
P("2. Tools and Methodology", h1)
P("Wireshark version: 4.6.9 (TShark 4.6.9).")
P("PCAP files used:")
P("- tcp-ecn-sample.pcap: TCP communication and a TCP/HTTP file transfer.")
P("- dns+icmp.pcapng: DNS and ICMP traffic.")
P("- http.cap: a simple HTTP request and response.")
P("- dns-remoteshell.pcap: optional advanced challenge (DNS anomaly).")
P("Filters applied: tcp, dns, http, tcp.port==53.")
P("Steps followed: install and open Wireshark; load a capture; inspect Packet List, Packet Details, and Packet Bytes; apply display filters; record findings with packet numbers; capture screenshots; write this report.")

# Task 1
P("3. Task 1 - Install and Explore Wireshark", h1)
P("Q1. What is Wireshark? A network protocol analyzer. It captures and displays network traffic packet by packet.")
P("Q2. What is a PCAP file? A file that stores captured network packets for later analysis.")
P("Q3. What information is displayed in the Packet List? Columns such as No., Time, Source, Destination, Protocol, Length, and Info for each packet.")
P("Q4. What is the purpose of the Packet Details pane? It shows the protocol layers and fields of the selected packet.")
P("Q5. What is the difference between a captured packet and a Wireshark display filter? A captured packet is actual recorded data. A display filter is a rule that shows only matching packets.")

# Task 2
P("4. Task 2 - Identify Network Protocols and Addresses", h1)
P("Required sample file: tcp-ecn-sample.pcap. Observed IPs: 1.1.23.3 and 1.1.12.1. Protocols: TCP and HTTP.")
data = [
    ["Packet No.", "Source IP", "Destination IP", "Protocol", "Length"],
    ["Packet 1", "1.1.23.3", "1.1.12.1", "TCP", "60"],
    ["Packet 2", "1.1.12.1", "1.1.23.3", "TCP", "58"],
    ["Packet 3", "1.1.23.3", "1.1.12.1", "TCP", "60"],
    ["Packet 4", "1.1.23.3", "1.1.12.1", "HTTP", "215"],
    ["Packet 5", "1.1.12.1", "1.1.23.3", "TCP", "310"],
]
t = Table(data, colWidths=[1*inch, 1.3*inch, 1.5*inch, 1*inch, 0.8*inch])
t.setStyle(TableStyle([('BACKGROUND',(0,0),(-1,0),colors.grey),('TEXTCOLOR',(0,0),(-1,0),colors.whitesmoke),('GRID',(0,0),(-1,-1),0.5,colors.black),('FONTNAME',(0,0),(-1,0),'Helvetica-Bold')]))
story.append(t)
story.append(Spacer(1,8))
P("Q6. What is the source IP address? Packets show two source IPs: 1.1.23.3 and 1.1.12.1.")
P("Q7. What is the destination IP address? The matching opposite IPs: 1.1.12.1 and 1.1.23.3.")
P("Q8. Why can source and destination addresses differ between packets? Communication is two-way. Each side sends packets to the other.")
P("Q9. What does the Protocol column tell you? The protocol used by the packet, such as TCP or HTTP.")
P("Q10. What does packet length represent? The size of the packet in bytes.")

# Task 3
P("5. Task 3 - Investigate TCP Communication", h1)
P("Required sample file: tcp-ecn-sample.pcap. Filter: tcp. Observed TCP ports: source 46557, destination 80.")
P("TCP three-way handshake observed: packet 1 SYN+ECE+CWR, packet 2 SYN+ACK+ECE, packet 3 ACK. FIN observed at packets 474 and 478.")
P("Q11. What is TCP? Transmission Control Protocol. It provides reliable, ordered delivery of data between applications.")
P("Q12. What is the difference between an IP address and a port number? An IP address identifies a device. A port number identifies an application or service on that device.")
P("Q13. What are source and destination ports? Numbers that identify the sending and receiving applications.")
P("Q14. What is the purpose of the TCP three-way handshake? To establish a connection before data transfer (SYN, SYN-ACK, ACK).")
P("Q15. What do the SYN, ACK, and FIN flags indicate? SYN starts a connection. ACK acknowledges data. FIN ends a connection.")
P("Q16. Can a single packet prove that a complete TCP connection was successful? No. One packet shows only one step. SYN, SYN-ACK, and ACK are needed to confirm.")

# Task 4
P("6. Task 4 - Analyze DNS Traffic", h1)
P("Required sample file: dns+icmp.pcapng (extracted). Filter: dns. ICMP packets were also present (echo request/reply).")
data2 = [
    ["Observation", "Finding"],
    ["Packet number", "24 (query), 25 (response) for www.wireshark.org; 1-3, 10-11, 16-17 for PTR queries"],
    ["Source IP", "192.168.43.9 (queries); 192.168.43.1 (responses)"],
    ["Destination IP", "192.168.43.1 (queries); 192.168.43.9 (responses)"],
    ["Queried domain name", "www.wireshark.org; 8.8.8.8.in-addr.arpa; 4.4.8.8.in-addr.arpa; 2.2.2.4.in-addr.arpa"],
    ["DNS query type", "A (1) for www.wireshark.org; PTR (12) for reverse lookups"],
    ["Response information", "www.wireshark.org -> 174.137.42.65; PTR: google-public-dns-a.google.com, google-public-dns-b.google.com, b.resolvers.Level3.net"],
]
t2 = Table(data2, colWidths=[1.6*inch, 5.0*inch])
t2.setStyle(TableStyle([('BACKGROUND',(0,0),(-1,0),colors.grey),('TEXTCOLOR',(0,0),(-1,0),colors.whitesmoke),('GRID',(0,0),(-1,-1),0.5,colors.black),('FONTNAME',(0,0),(-1,0),'Helvetica-Bold'),('VALIGN',(0,0),(-1,-1),'TOP')]))
story.append(t2)
story.append(Spacer(1,8))
P("Q17. What is DNS? Domain Name System. It translates domain names to IP addresses.")
P("Q18. What is a DNS query? A request from a client to resolve a name.")
P("Q19. What is a DNS response? The server's reply with the resolved address or an error.")
P("Q20. What is the difference between DNS and HTTP? DNS resolves names. HTTP transfers web content.")
P("Q21. Why might a cybersecurity analyst investigate unusual DNS traffic? DNS can be used for data exfiltration or malware communication.")
P("Q22. Does an unusual domain name alone prove malicious activity? No. More evidence is needed, such as payload, reputation, and behavior.")

# Task 5
P("7. Task 5 - Examine Basic HTTP Traffic", h1)
P("Required sample file: http.cap. Filter: http. Client 145.254.160.237 talked to 65.208.228.223 and 216.239.59.99.")
data3 = [
    ["Item", "Finding"],
    ["Packet number", "4 (request), 38 (response) for /download.html; 18, 27 for ads"],
    ["HTTP method", "GET"],
    ["Request URI", "/download.html"],
    ["HTTP version", "HTTP/1.1"],
    ["Response status code", "200 OK"],
    ["Observation", "Client requested /download.html; server returned 200 OK with text/html."],
]
t3 = Table(data3, colWidths=[1.6*inch, 5.0*inch])
t3.setStyle(TableStyle([('BACKGROUND',(0,0),(-1,0),colors.grey),('TEXTCOLOR',(0,0),(-1,0),colors.whitesmoke),('GRID',(0,0),(-1,-1),0.5,colors.black),('FONTNAME',(0,0),(-1,0),'Helvetica-Bold'),('VALIGN',(0,0),(-1,-1),'TOP')]))
story.append(t3)
story.append(Spacer(1,8))
P("Q23. What is HTTP? Hypertext Transfer Protocol. It is an application-layer protocol for web communication.")
P("Q24. What is the purpose of an HTTP request? The client asks the server for a resource.")
P("Q25. What is the purpose of an HTTP response? The server returns the requested resource or a status.")
P("Q26. What is the difference between HTTP and HTTPS? HTTPS encrypts traffic with TLS. HTTP is unencrypted.")
P("Q27. What information can an analyst learn from an HTTP packet capture? Methods, URIs, headers, status codes, and content.")
P("Q28. Why can unencrypted HTTP traffic expose information? Anyone who can observe the traffic can read the requests and responses.")

# Task 6
P("8. Task 6 - Network Investigation Summary", h1)
P("Protocols observed: TCP, HTTP, DNS, ICMP. The optional capture also showed TELNET and ARP.")
P("Source and destination addresses identified:")
P("- 1.1.23.3 and 1.1.12.1 (TCP/HTTP file transfer).")
P("- 145.254.160.237 with 65.208.228.223 and 216.239.59.99 (HTTP).")
P("- 192.168.43.9 and 192.168.43.1 (DNS/ICMP).")
P("- 192.168.1.3 and 192.168.1.2 (optional DNS anomaly capture).")
P("What I learned from TCP traffic: a three-way handshake (SYN, SYN-ACK, ACK), data transfer, and FIN to close. ECN flags were present. Ports: 46557 to 80.")
P("Was DNS traffic present? Yes, in dns+icmp.pcapng. Queries included PTR and A types with responses.")
P("What I learned from HTTP: GET requests and 200 OK responses over HTTP/1.1.")
P("Unusual activity: In the main captures, no suspicious activity was established. In the optional capture, TCP traffic on port 53 carried non-DNS data and TELNET (port 23) was observed. This may warrant further investigation, but the capture does not establish an attack.")
P("Additional evidence needed: full payloads, longer captures, baseline traffic, host logs, and threat intelligence.")

# Evidence table
P("Evidence table", h2)
data4 = [
    ["Finding", "Packet Reference", "Evidence", "Confidence"],
    ["TCP three-way handshake observed", "1-3", "SYN, SYN-ACK, ACK flags", "High"],
    ["HTTP GET with 200 OK", "4, 38", "Method, URI, status code", "High"],
    ["DNS resolution of www.wireshark.org", "24-25", "Query and response, A record", "High"],
    ["TCP on port 53 (optional capture)", "18-32", "Retransmissions, non-DNS data", "Medium"],
]
t4 = Table(data4, colWidths=[2.2*inch, 1.2*inch, 2.0*inch, 0.9*inch])
t4.setStyle(TableStyle([('BACKGROUND',(0,0),(-1,0),colors.grey),('TEXTCOLOR',(0,0),(-1,0),colors.whitesmoke),('GRID',(0,0),(-1,-1),0.5,colors.black),('FONTNAME',(0,0),(-1,0),'Helvetica-Bold'),('VALIGN',(0,0),(-1,-1),'TOP'),('FONTSIZE',(0,0),(-1,-1),9)]))
story.append(t4)

# Evidence and screenshots
story.append(PageBreak())
P("9. Evidence and Screenshots", h1)
img("wireshark_tcp_loaded.png", "Figure 1: Wireshark with tcp-ecn-sample.pcap loaded (Task 1 and Task 2 evidence).")
img("wireshark_tcp_filter.png", "Figure 2: Wireshark with tcp filter applied; packet 1 selected showing TCP details (Task 3 evidence).")
img("wireshark_dns_filter.png", "Figure 3: Wireshark with dns filter applied (Task 4 evidence).")
img("wireshark_http_filter.png", "Figure 4: Wireshark with http filter applied (Task 5 evidence).")
img("wireshark_dns_anomaly.png", "Figure 5: Optional challenge - tcp.port==53 filter on dns-remoteshell.pcap showing TCP on DNS port.")

# Optional challenge
P("10. Optional Challenge - Investigate a DNS Anomaly", h1)
P("File used: dns-remoteshell.pcap.")
P("Unusual patterns observed: TCP traffic on port 53 (normally DNS) between 192.168.1.3 and 192.168.1.2, with retransmissions. A TELNET session on port 23 was also observed. An HTTP GET to /images/empty.gif occurred.")
P("Relevant packet numbers and timestamps: frames 18-32 (about 25.5 to 28.0 seconds); TELNET frames 83-105; HTTP frames 74-75.")
P("Why this may warrant further investigation: using the DNS port for non-DNS TCP traffic can hide a remote shell. TELNET is unencrypted.")
P("What the capture does and does not establish: It shows an anomalous traffic pattern. It does not prove compromise, identify an attacker, or show payload execution.")

# Conclusion
P("11. Conclusion", h1)
P("I learned to open and inspect a PCAP file, identify basic protocols and addresses, examine TCP, DNS, and HTTP traffic, apply display filters, and write an evidence-based investigation report.")
P("Further evidence that could improve the investigation: full packet payloads, longer captures, baseline traffic, host logs, and threat intelligence.")

# References
P("12. References", h1)
P("- Wireshark official website: https://www.wireshark.org/")
P("- Official sample capture collection: https://wiki.wireshark.org/SampleCaptures")
P("- Wireshark resources: https://www.wireshark.org/resources.html")
P("- Wireshark TCP protocol reference: https://wiki.wireshark.org/Transmission_Control_Protocol")
P("- Wireshark HTTP protocol reference: https://wiki.wireshark.org/HTTP")

doc.build(story)
print("Built", out)

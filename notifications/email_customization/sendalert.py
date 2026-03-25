from email_customization.sendemail import email_send

def send_alert(systemID, dateTime, waveform, emails):

    subject = "SD-Project Alert"
    sender = "rPI Senior Design"

    recipients = []
    recipients.append(emails) #<- manage this list using the email database table

    attachments = []
    #attachments.append(waveform)     #may be able to send waveform image if that is available

    body = ""

    # ------------- check new posts from peppe8o.com ----------------------------
    body=body+"<b>Alert from Server Noise Health-Monitor</b><br><br>"

    #body=body+"Module $(systemID) detected a possible issue at (datetime)"

    # ------------------- SEND RESULT REPORT -------------------------------
    email_send(recipients, subject, body, sender, attachments)

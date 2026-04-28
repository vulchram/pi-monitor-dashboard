from email_customization.sendemail import email_send

class Alert:
    #create new alert object w/ empty attachments/body fields
    def __init__(self, creationTime):
        self.attachments = []
        self.body = ""
        self.creationTime = creationTime

    #add to a previously created alert object
    def continue_alert(self, systemID, dateTime, waveform):
        if (waveform != ""):
            self.attachments.append(waveform)     #may be able to send waveform image if that is available
        #body=body+"<b>Alert from Server Noise Health-Monitor</b><br><br>"
        #add current alert to email
        self.body=f"{self.body} \n Module {systemID} detected a possible issue at {dateTime}"

    #send an email with the body and attachments from the current alert object
    def send_alert(self, emails):
        subject = "SD-Project Alert"
        sender = "rPI Senior Design"

        recipients = []
        recipients.append(emails) #<- manage this list using the email database table

        # ------------------- SEND RESULT REPORT -------------------------------
        email_send(recipients, subject, self.body, sender, self.attachments)


   



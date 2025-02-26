# Chagas Harmonization Tool
A simple web application for classifying and managing variables related to Chagas disease according to the Kuschnir, Brazilian, Latin-American, and SBC classifications. Developed in PHP and JS, it presents a questionnaire format that displays the "severity" level for each classification based on user inputs.

## Usage
To use and test this project, you will need to first clone this repo into your directory of choice and make sure your PWD is in the root of **/chagas-tool**. Make sure you have also installed Docker, as it is not mandatory, but it will make the process easier. If everything is completed, you can follow these steps:

> **1.- Create a Docker image using the *dockerfile* (if you don't want to use docker, skip this step)**
>
>> docker build -t chagas-tool-image
>
> **2.- When you have your image created, you can create a container depending on your needs**
>
>> #### For development purposes (if anything on the code changes it will be reflected in real time)
>>
>>> docker run -d --restart unless-stopped -p 5550:80 -v "$(pwd)":/var/www/html --name chagas-tool-container chagas-tool-image - *(Recommended: it will create a persistent development container)*
>>
>> **or**
>>
>>> docker run -p 5550:80 -v "$(pwd)":/var/www/html --name chagas-tool-container chagas-tool-image - *(If you prefer to manually start the container everytime)*
>>
>> **or**
>>
>>> php -S localhost:80 - *(If you don't have Docker installed)*
>>
>>
>> #### For usage only (it will NOT reflect changes in real time)
>>
>>> docker run -d --restart unless-stopped -p 5550:80 --name chagas-tool-container chagas-tool-image - *(Recommended: it will create a persistent container)*
>>
>> **or**
>>
>>> docker run -p 5550:80 --name chagas-tool-container chagas-tool-image - *(If you prefer to manually start the container everytime)*  
>>
>> &nbsp;
>
> **3.- With your container/server of choice created, you can access in your browser using localhost**
>
>> localhost:5550
>
> **(Note: You can change the names and ports of the image/container/server as you please, but these are good examples of differentiated ones)**


